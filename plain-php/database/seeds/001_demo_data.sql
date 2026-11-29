USE rudcoin;
INSERT IGNORE INTO students(email,password_hash,full_name,student_group,role) VALUES
('student@rudn.ru','$2y$12$L4i/CKdLzPFkR6ZJh..WOOBwfH7PFsRRXmw3GmkhhPbLjuW5UR51K','Анна Смирнова','ХБИбд-01-25','ROLE_USER'),
('manager@rudn.ru','$2y$12$L4i/CKdLzPFkR6ZJh..WOOBwfH7PFsRRXmw3GmkhhPbLjuW5UR51K','Мария Иванова','ВШУ','ROLE_MANAGER'),
('admin@rudn.ru','$2y$12$L4i/CKdLzPFkR6ZJh..WOOBwfH7PFsRRXmw3GmkhhPbLjuW5UR51K','Администратор НСО','ВШУ','ROLE_ADMIN'),
('student04@rudn.ru','$2y$12$L4i/CKdLzPFkR6ZJh..WOOBwfH7PFsRRXmw3GmkhhPbLjuW5UR51K','Студент 04','ХБИбд-01-25','ROLE_USER'),
('student05@rudn.ru','$2y$12$L4i/CKdLzPFkR6ZJh..WOOBwfH7PFsRRXmw3GmkhhPbLjuW5UR51K','Студент 05','ХБИбд-01-25','ROLE_USER'),
('student06@rudn.ru','$2y$12$L4i/CKdLzPFkR6ZJh..WOOBwfH7PFsRRXmw3GmkhhPbLjuW5UR51K','Студент 06','ХБИбд-01-25','ROLE_USER'),
('student07@rudn.ru','$2y$12$L4i/CKdLzPFkR6ZJh..WOOBwfH7PFsRRXmw3GmkhhPbLjuW5UR51K','Студент 07','ХБИбд-01-25','ROLE_USER'),
('student08@rudn.ru','$2y$12$L4i/CKdLzPFkR6ZJh..WOOBwfH7PFsRRXmw3GmkhhPbLjuW5UR51K','Студент 08','ХБИбд-01-25','ROLE_USER'),
('student09@rudn.ru','$2y$12$L4i/CKdLzPFkR6ZJh..WOOBwfH7PFsRRXmw3GmkhhPbLjuW5UR51K','Студент 09','ХБИбд-01-25','ROLE_USER'),
('student10@rudn.ru','$2y$12$L4i/CKdLzPFkR6ZJh..WOOBwfH7PFsRRXmw3GmkhhPbLjuW5UR51K','Студент 10','ХБИбд-01-25','ROLE_USER');
INSERT INTO events(title,description,category,event_date,coin_reward) VALUES
('Забег Дружбы','Больше 60 участников, 76 регистраций','Физкультурно-спортивное','2026-09-05 11:00:00',6),
('День программиста','','Научно-образовательное','2026-09-15 12:00:00',7),
('Велозаезд','15 участников','Физкультурно-спортивное','2026-09-22 12:00:00',6),
('Забег Дружбы','Больше 70 участников, 102 регистрации','Физкультурно-спортивное','2026-10-09 18:00:00',6),
('Универсиада РУДН-ОН','68 регистраций','Физкультурно-спортивное','2026-10-20 12:00:00',8),
('ВШУ: формула твоей карьеры','Профориентационная лекция','Научно-образовательное','2026-10-26 16:00:00',6),
('День рождения кафедры ЦМ','','Культурно-творческое','2026-11-06 12:00:00',6),
('Лекция + квиз','Современные технологии цифровизации бизнеса · 1С','Научно-образовательное','2026-03-17 12:00:00',8),
('Мастер-класс Figma','Онлайн-сервис Figma','Профессиональное','2026-03-26 16:30:00',10),
('Студенческий семинар','Интернет будущего · ВШУ, ФИИ','Научно-образовательное','2026-04-04 12:00:00',12),
('Бизнес-тренинг','Как построить IT-карьеру в России','Профессиональное','2026-04-10 15:00:00',10),
('Студенческий дуализм','Как влюбиться в учёбу и не проспать жизнь','Научно-образовательное','2026-04-14 12:00:00',6),
('Бизнес на страсти','Экскурсия о нишевом продукте','Профессиональное','2026-04-16 11:30:00',6),
('Маркетинговые коммуникации 2026','Мастер-класс','Профессиональное','2026-04-23 12:00:00',10),
('Самопрезентация','Мастер-класс','Профессиональное','2026-04-30 12:00:00',10);
INSERT INTO privileges(title,description,cost_coins) SELECT 'Сертификат Vibes','Обед в Vibes',100 WHERE NOT EXISTS(SELECT 1 FROM privileges WHERE title='Сертификат Vibes');
INSERT INTO privileges(title,description,cost_coins) SELECT 'Футболка РУДН','Фирменная футболка',200 WHERE NOT EXISTS(SELECT 1 FROM privileges WHERE title='Футболка РУДН');
INSERT INTO privileges(title,description,cost_coins) SELECT 'Карта участника','Привилегия участника',70 WHERE NOT EXISTS(SELECT 1 FROM privileges WHERE title='Карта участника');
INSERT INTO privileges(title,description,cost_coins) SELECT 'Блокнот РУДН','Фирменный блокнот',35 WHERE NOT EXISTS(SELECT 1 FROM privileges WHERE title='Блокнот РУДН');
