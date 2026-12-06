<?php
declare(strict_types=1);
namespace App\Controller;
use App\Dto\CreateCustomerInput;
use App\Dto\CreateOrderInput;
use App\Dto\UpdateOrderStatusInput;
use App\Dto\UpdateCustomerInput;
use App\Entity\Product;
use App\Entity\SalesOrder;
use App\Entity\User;
use App\Service\OrderService;
use Doctrine\ORM\EntityManagerInterface;
use FOS\RestBundle\Controller\AbstractFOSRestController;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
#[Route('/api')]
final class ApiController extends AbstractFOSRestController {
 public function __construct(private EntityManagerInterface $em,private SerializerInterface $serializer,private ValidatorInterface $validator,private UserPasswordHasherInterface $hasher){}
 #[Route('/customers',methods:['GET'],name:'api_customers')] #[OA\Get(summary:'Список клиентов',tags:['Customers'])]
 public function customers(Request $r):JsonResponse {
  [$p,$l]=$this->pageLimit($r);if($p instanceof JsonResponse)return $p;
  $q=$this->em->getRepository(User::class)->createQueryBuilder('u');$sort=(string)$r->query->get('sort','id_asc');$allowed=['id_asc'=>['u.id','ASC'],'id_desc'=>['u.id','DESC'],'name_asc'=>['u.fullName','ASC'],'name_desc'=>['u.fullName','DESC']];if(!isset($allowed[$sort]))return $this->error(400,'Bad Request','Недопустимый sort.');$q->orderBy($allowed[$sort][0],$allowed[$sort][1]);
  if($s=trim((string)$r->query->get('search','')))$q->andWhere('LOWER(u.fullName) LIKE :s OR LOWER(u.email) LIKE :s')->setParameter('s','%'.mb_strtolower($s).'%');
  $total=(int)(clone $q)->select('COUNT(u.id)')->getQuery()->getSingleScalarResult();
  return $this->listJson($q->setFirstResult(($p[0]-1)*$p[1])->setMaxResults($p[1])->getQuery()->getResult(),'api:customer',$p[0],$p[1],$total);
 }
 #[Route('/customers/{id}',requirements:['id'=>'\d+'],methods:['GET'],name:'api_customer')] #[OA\Get(summary:'Карточка клиента',tags:['Customers'])]
 public function customer(int $id):JsonResponse{return $this->one(User::class,$id,'api:customer');}
 #[Route('/customers',methods:['POST'],name:'api_customer_create')] #[OA\Post(summary:'Создать клиента',tags:['Customers'],requestBody:new OA\RequestBody(required:true,content:new OA\JsonContent(ref:new Model(type:CreateCustomerInput::class))))]
 public function createCustomer(Request $r):JsonResponse {
  $d=$this->dto($r,CreateCustomerInput::class);if($d instanceof JsonResponse)return $d;$email=mb_strtolower(trim($d->email));
  if($this->em->getRepository(User::class)->findOneBy(['email'=>$email]))return $this->error(409,'Conflict','Email уже зарегистрирован.');
  $u=new User($email,$d->fullName);$u->setPassword($this->hasher->hashPassword($u,$d->password));$this->em->persist($u);$this->em->flush();return $this->one(User::class,(int)$u->getId(),'api:customer',201);
 }
 #[Route('/customers/{id}',requirements:['id'=>'\\d+'],methods:['PATCH'],name:'api_customer_update')]
 #[OA\Patch(summary:'Изменить данные клиента',tags:['Customers'],requestBody:new OA\RequestBody(required:true,content:new OA\JsonContent(ref:new Model(type:UpdateCustomerInput::class))))]
 public function updateCustomer(int $id,Request $r):JsonResponse {
  $d=$this->dto($r,UpdateCustomerInput::class);if($d instanceof JsonResponse)return $d;
  $u=$this->em->getRepository(User::class)->find($id);if(!$u)return $this->error(404,'Not Found','Клиент не найден.');
  if($d->email===null&&$d->fullName===null)return $this->error(422,'Unprocessable Content','Передайте email и/или fullName.');
  if($d->email!==null){$email=mb_strtolower(trim($d->email));$existing=$this->em->getRepository(User::class)->findOneBy(['email'=>$email]);if($existing&&$existing->getId()!==$id)return $this->error(409,'Conflict','Email уже используется.');$u->setEmail($email);}
  if($d->fullName!==null){if(trim($d->fullName)==='')return $this->error(422,'Unprocessable Content','Имя не может быть пустым.');$u->setFullName($d->fullName);}
  $this->em->flush();return $this->one(User::class,$id,'api:customer');
 }
 #[Route('/orders',methods:['GET'],name:'api_orders')] #[OA\Get(summary:'Список заказов',tags:['Orders'])]
 public function orders(Request $r):JsonResponse {
  [$p,$l]=$this->pageLimit($r);if($p instanceof JsonResponse)return $p;$q=$this->em->getRepository(SalesOrder::class)->createQueryBuilder('o');$sort=(string)$r->query->get('sort','created_desc');$allowed=['created_asc'=>['o.createdAt','ASC'],'created_desc'=>['o.createdAt','DESC'],'amount_asc'=>['o.amountCoins','ASC'],'amount_desc'=>['o.amountCoins','DESC']];if(!isset($allowed[$sort]))return $this->error(400,'Bad Request','Недопустимый sort.');$q->orderBy($allowed[$sort][0],$allowed[$sort][1]);
  $s=(string)$r->query->get('status','');if($s!==''){if(!in_array($s,SalesOrder::STATUSES,true))return $this->error(400,'Bad Request','Неизвестный status.');$q->andWhere('o.status=:s')->setParameter('s',$s);}
  $total=(int)(clone $q)->select('COUNT(o.id)')->getQuery()->getSingleScalarResult();return $this->listJson($q->setFirstResult(($p[0]-1)*$p[1])->setMaxResults($p[1])->getQuery()->getResult(),'api:order',$p[0],$p[1],$total);
 }
 #[Route('/orders/{id}',requirements:['id'=>'\d+'],methods:['GET'],name:'api_order')] #[OA\Get(summary:'Карточка заказа',tags:['Orders'])]
 public function order(int $id):JsonResponse{return $this->one(SalesOrder::class,$id,'api:order');}
 #[Route('/orders',methods:['POST'],name:'api_order_create')] #[OA\Post(summary:'Создать заказ',tags:['Orders'],requestBody:new OA\RequestBody(required:true,content:new OA\JsonContent(ref:new Model(type:CreateOrderInput::class))))]
 public function createOrder(Request $r,OrderService $orders):JsonResponse {
  $d=$this->dto($r,CreateOrderInput::class);if($d instanceof JsonResponse)return $d;$owner=$this->em->getRepository(User::class)->find($d->customerId);if(!$owner)return $this->error(404,'Not Found','Клиент не найден.');
  $o=new SalesOrder($owner,(int)$d->amountCoins);$o->setOrderNumber($orders->nextOrderNumber());$this->em->persist($o);$this->em->flush();return $this->one(SalesOrder::class,(int)$o->getId(),'api:order',201);
 }
 #[Route('/orders/{id}/status',requirements:['id'=>'\d+'],methods:['PATCH'],name:'api_order_status')] #[OA\Patch(summary:'Изменить статус заказа',tags:['Orders'],requestBody:new OA\RequestBody(required:true,content:new OA\JsonContent(ref:new Model(type:UpdateOrderStatusInput::class))))]
 public function updateStatus(int $id,Request $r,OrderService $orders):JsonResponse {
  $d=$this->dto($r,UpdateOrderStatusInput::class);if($d instanceof JsonResponse)return $d;$o=$this->em->getRepository(SalesOrder::class)->find($id);if(!$o)return $this->error(404,'Not Found','Заказ не найден.');
  try{$orders->changeStatus($o,\App\Enum\OrderStatus::from($d->status));}catch(\DomainException $e){return $this->error(409,'Conflict',$e->getMessage());}return $this->one(SalesOrder::class,$id,'api:order');
 }
 #[Route('/products',methods:['GET'],name:'api_products')] #[OA\Get(summary:'Каталог продуктов',tags:['Products'])]
 public function products(Request $r):Response {
  [$p,$l]=$this->pageLimit($r);if($p instanceof JsonResponse)return $p;$q=$this->em->getRepository(Product::class)->createQueryBuilder('p')->andWhere('p.active=true');$sort=(string)$r->query->get('sort','name_asc');$allowed=['name_asc'=>['p.name','ASC'],'name_desc'=>['p.name','DESC'],'price_asc'=>['p.priceCoins','ASC'],'price_desc'=>['p.priceCoins','DESC']];if(!isset($allowed[$sort]))return $this->error(400,'Bad Request','Недопустимый sort.');$q->orderBy($allowed[$sort][0],$allowed[$sort][1]);
  if($s=trim((string)$r->query->get('search','')))$q->andWhere('LOWER(p.name) LIKE :s')->setParameter('s','%'.mb_strtolower($s).'%');
  $total=(int)(clone $q)->select('COUNT(p.id)')->getQuery()->getSingleScalarResult();$items=$q->setFirstResult(($p[0]-1)*$p[1])->setMaxResults($p[1])->getQuery()->getResult();
  $data=json_decode($this->serializer->serialize($items,'json',['groups'=>['api:product']]),true,512,JSON_THROW_ON_ERROR);
  return $this->handleView($this->view(['data'=>$data,'meta'=>['page'=>$p[0],'limit'=>$p[1],'total'=>$total]],200));
 }
 #[Route('/products/{id}',requirements:['id'=>'\d+'],methods:['GET'],name:'api_product')] #[OA\Get(summary:'Карточка продукта',tags:['Products'])]
 public function product(int $id):JsonResponse{return $this->one(Product::class,$id,'api:product');}
 private function dto(Request $r,string $class):object|JsonResponse {
  try{$d=$this->serializer->deserialize($r->getContent(),$class,'json');}catch(\Throwable){return $this->error(400,'Bad Request','Некорректный JSON.');}
  $violations=$this->validator->validate($d);if(count($violations)){$errors=[];foreach($violations as $v)$errors[]=['field'=>$v->getPropertyPath(),'message'=>$v->getMessage()];return new JsonResponse(['type'=>'about:blank','title'=>'Unprocessable Content','status'=>422,'detail'=>'Проверьте входные данные.','errors'=>$errors],422);}return $d;
 }
 private function pageLimit(Request $r):array|JsonResponse {
  $p=filter_var($r->query->get('page',1),FILTER_VALIDATE_INT);$l=filter_var($r->query->get('limit',20),FILTER_VALIDATE_INT);
  if($p===false||$p<1||$l===false||$l<1||$l>100)return $this->error(400,'Bad Request','page должен быть >= 1, limit — от 1 до 100.');return [$p,$l];
 }
 private function listJson(array $items,string $group,int $p,int $l,int $total):JsonResponse {
  $data=json_decode($this->serializer->serialize($items,'json',['groups'=>[$group]]),true,512,JSON_THROW_ON_ERROR);return new JsonResponse(['data'=>$data,'meta'=>['page'=>$p,'limit'=>$l,'total'=>$total]]);
 }
 private function one(string $class,int $id,string $group,int $status=200):JsonResponse {
  $e=$this->em->getRepository($class)->find($id);if(!$e)return $this->error(404,'Not Found','Ресурс не найден.');return new JsonResponse($this->serializer->serialize($e,'json',['groups'=>[$group]]),$status,[],true);
 }
 private function error(int $s,string $title,string $detail):JsonResponse{return new JsonResponse(['type'=>'about:blank','title'=>$title,'status'=>$s,'detail'=>$detail,'errors'=>[]],$s);}
}
