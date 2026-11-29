<?php
declare(strict_types=1);
namespace App\Service;
use League\Flysystem\FilesystemOperator;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Uid\Uuid;use Symfony\Component\DependencyInjection\Attribute\Target;
final readonly class MediaStorage {
 public function __construct(#[Target('media.storage')] private FilesystemOperator $mediaStorage){}
 public function delete(string $key):void {$this->mediaStorage->delete($key);}
 public function store(UploadedFile $file):array {
  if(($file->getSize()??0)>5*1024*1024)throw new \InvalidArgumentException('Файл больше 5 MB');
  $mime=(new \finfo(FILEINFO_MIME_TYPE))->file($file->getPathname());
  if(!in_array($mime,['image/jpeg','image/png','image/webp'],true))throw new \InvalidArgumentException('Разрешены только JPEG, PNG и WebP');
  $info=@getimagesize($file->getPathname());
  if(!$info||$info[0]<1||$info[1]<1||$info[0]>6000||$info[1]>6000)throw new \InvalidArgumentException('Некорректные размеры изображения');
  $extension=match($mime){'image/jpeg'=>'jpg','image/png'=>'png',default=>'webp'};
  $key=Uuid::v7()->toRfc4122().'.'.$extension;
  $stream=fopen($file->getPathname(),'rb');try{$this->mediaStorage->writeStream($key,$stream);}finally{if(is_resource($stream))fclose($stream);}
  $thumbKey='thumbs/'.$key.'.jpg';$this->writeThumbnail($file->getPathname(),$thumbKey,$info[0],$info[1]);
  return ['key'=>$key,'thumbnailKey'=>$thumbKey,'mime'=>$mime,'size'=>$file->getSize()??0,'checksum'=>hash_file('sha256',$file->getPathname()),'width'=>$info[0],'height'=>$info[1],'originalName'=>mb_substr(basename($file->getClientOriginalName()),0,255)];
 }
 private function writeThumbnail(string $path,string $key,int $width,int $height):void {
  if(!function_exists('imagecreatefromstring'))return;
  $source=@imagecreatefromstring((string)file_get_contents($path));if(!$source)return;
  $scale=min(400/$width,400/$height,1);$w=max(1,(int)round($width*$scale));$h=max(1,(int)round($height*$scale));$thumb=imagecreatetruecolor($w,$h);
  imagecopyresampled($thumb,$source,0,0,0,0,$w,$h,$width,$height);ob_start();imagejpeg($thumb,null,85);$bytes=(string)ob_get_clean();imagedestroy($source);imagedestroy($thumb);$this->mediaStorage->write($key,$bytes);
 }
}
