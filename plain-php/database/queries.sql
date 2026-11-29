-- Список студентов
SELECT id,email,full_name,student_group FROM students ORDER BY full_name;
-- Регистрации и мероприятия студента
SELECT e.title,e.event_date,r.status FROM registrations r JOIN events e ON e.id=r.event_id WHERE r.student_id=? ORDER BY e.event_date DESC;
-- Баланс кошелька и число операций
SELECT s.id,s.full_name,COALESCE(SUM(t.amount),0) AS balance,COUNT(t.id) AS operations FROM students s LEFT JOIN wallet_transactions t ON t.student_id=s.id GROUP BY s.id,s.full_name;
-- Студенты без регистраций
SELECT s.id,s.full_name FROM students s LEFT JOIN registrations r ON r.student_id=s.id WHERE r.id IS NULL;
-- Топ-5 балансов
SELECT s.id,s.full_name,COALESCE(SUM(t.amount),0) AS balance FROM students s LEFT JOIN wallet_transactions t ON t.student_id=s.id GROUP BY s.id,s.full_name ORDER BY balance DESC LIMIT 5;
