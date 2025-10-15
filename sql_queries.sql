-- Задание 2: SQL запросы для работы с книгами и авторами

-- Создание таблиц для демонстрации
CREATE TABLE book (
    id INTEGER PRIMARY KEY,
    title VARCHAR(255) NOT NULL
);

CREATE TABLE author (
    id INTEGER PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL
);

CREATE TABLE book_to_author (
    id INTEGER PRIMARY KEY,
    book_id INTEGER NOT NULL,
    author_id INTEGER NOT NULL,
    FOREIGN KEY (book_id) REFERENCES book(id),
    FOREIGN KEY (author_id) REFERENCES author(id)
);

-- Вставка тестовых данных
INSERT INTO book (id, title) VALUES 
(1, 'Война и мир'),
(2, 'Анна Каренина'),
(3, 'Евгений Онегин'),
(4, 'Мастер и Маргарита'),
(5, 'Собачье сердце');

INSERT INTO author (id, full_name) VALUES 
(1, 'Лев Толстой'),
(2, 'Александр Пушкин'),
(3, 'Михаил Булгаков');

INSERT INTO book_to_author (id, book_id, author_id) VALUES 
(1, 1, 1),  -- Война и мир - Лев Толстой
(2, 2, 1),  -- Анна Каренина - Лев Толстой
(3, 3, 2),  -- Евгений Онегин - Александр Пушкин
(4, 4, 3),  -- Мастер и Маргарита - Михаил Булгаков
(5, 5, 3);  -- Собачье сердце - Михаил Булгаков

-- ВАРИАНТ 1: Использование JOIN
SELECT 
    b.title AS 'Название книги',
    COUNT(bta.author_id) AS 'Количество авторов книги',
    GROUP_CONCAT(a.full_name SEPARATOR ', ') AS 'Имена авторов книги через ","'
FROM book b
LEFT JOIN book_to_author bta ON b.id = bta.book_id
LEFT JOIN author a ON bta.author_id = a.id
GROUP BY b.id, b.title
ORDER BY COUNT(bta.author_id) ASC;

-- ВАРИАНТ 2: Использование вложенного запроса
SELECT 
    b.title AS 'Название книги',
    (SELECT COUNT(*) FROM book_to_author bta WHERE bta.book_id = b.id) AS 'Количество авторов книги',
    (SELECT GROUP_CONCAT(a.full_name SEPARATOR ', ') 
     FROM book_to_author bta2 
     JOIN author a ON bta2.author_id = a.id 
     WHERE bta2.book_id = b.id) AS 'Имена авторов книги через ","'
FROM book b
ORDER BY (SELECT COUNT(*) FROM book_to_author bta WHERE bta.book_id = b.id) ASC;

-- ОСОБЕННОСТИ ИСПОЛЬЗОВАНИЯ JOIN:

/*
1. ПРОИЗВОДИТЕЛЬНОСТЬ:
   - JOIN обычно более эффективен для больших объемов данных
   - Вложенные запросы могут выполняться медленнее, особенно при больших таблицах
   - JOIN позволяет оптимизатору запросов лучше планировать выполнение

2. ЧИТАЕМОСТЬ КОДА:
   - JOIN делает запрос более структурированным и понятным
   - Вложенные запросы могут усложнять понимание логики
   - JOIN лучше подходит для сложных связей между таблицами

3. ГИБКОСТЬ:
   - JOIN позволяет легко добавлять дополнительные таблицы
   - Вложенные запросы ограничены в возможностях расширения
   - JOIN поддерживает различные типы соединений (INNER, LEFT, RIGHT, FULL)

4. ОПТИМИЗАЦИЯ:
   - Современные СУБД лучше оптимизируют JOIN запросы
   - JOIN позволяет использовать индексы более эффективно
   - Вложенные запросы могут приводить к повторному выполнению подзапросов

5. СОВМЕСТИМОСТЬ:
   - JOIN является стандартом SQL и поддерживается всеми СУБД
   - Вложенные запросы также стандартны, но могут иметь различия в синтаксисе

РЕКОМЕНДАЦИЯ: 
Используйте JOIN для большинства случаев, когда нужно объединить данные из нескольких таблиц.
Вложенные запросы лучше применять для простых случаев или когда нужна специфическая логика.
*/
