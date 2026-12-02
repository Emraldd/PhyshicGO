USE physicgo;
SET NAMES utf8mb4;

CREATE TABLE stages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    position INT UNSIGNED NOT NULL UNIQUE,
    title VARCHAR(160) NOT NULL
) ENGINE=InnoDB;
CREATE TABLE topics (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(160) NOT NULL
) ENGINE=InnoDB;
CREATE TABLE lessons (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    stage_id INT UNSIGNED NOT NULL,
    topic_id INT UNSIGNED NOT NULL,
    position INT UNSIGNED NOT NULL,
    title VARCHAR(200) NOT NULL,
    pass_count INT UNSIGNED NOT NULL,
    UNIQUE (stage_id, position),
    FOREIGN KEY (stage_id) REFERENCES stages(id),
    FOREIGN KEY (topic_id) REFERENCES topics(id)
) ENGINE=InnoDB;
CREATE TABLE theory_blocks (
    lesson_id INT UNSIGNED NOT NULL,
    position INT UNSIGNED NOT NULL,
    heading VARCHAR(200) NOT NULL,
    body TEXT NOT NULL,
    PRIMARY KEY (lesson_id, position),
    FOREIGN KEY (lesson_id) REFERENCES lessons(id)
) ENGINE=InnoDB;
CREATE TABLE questions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lesson_id INT UNSIGNED NOT NULL,
    position INT UNSIGNED NOT NULL,
    kind ENUM('choice','number','formula') NOT NULL,
    prompt TEXT NOT NULL,
    options_json JSON NOT NULL,
    accepted_json JSON NOT NULL,
    unit VARCHAR(32) NOT NULL DEFAULT '',
    hint TEXT NOT NULL,
    explanation TEXT NOT NULL,
    UNIQUE (lesson_id, position),
    FOREIGN KEY (lesson_id) REFERENCES lessons(id)
) ENGINE=InnoDB;
CREATE TABLE attempts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    lesson_id INT UNSIGNED NULL,
    status ENUM('active','passed','failed','reviewed') NOT NULL DEFAULT 'active',
    step INT UNSIGNED NOT NULL DEFAULT 1,
    reward INT UNSIGNED NOT NULL DEFAULT 0,
    INDEX (user_id,status,lesson_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id)
) ENGINE=InnoDB;
CREATE TABLE attempt_items (
    attempt_id INT UNSIGNED NOT NULL,
    position INT UNSIGNED NOT NULL,
    question_id INT UNSIGNED NOT NULL,
    tries TINYINT UNSIGNED NOT NULL DEFAULT 0,
    first_ok BOOLEAN NOT NULL DEFAULT FALSE,
    last_ok BOOLEAN NOT NULL DEFAULT FALSE,
    first_answer TEXT,
    last_answer TEXT,
    PRIMARY KEY (attempt_id,position),
    FOREIGN KEY (attempt_id) REFERENCES attempts(id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES questions(id)
) ENGINE=InnoDB;
CREATE TABLE topic_reviews (
    user_id INT UNSIGNED NOT NULL,
    topic_id INT UNSIGNED NOT NULL,
    due_on DATE NOT NULL,
    interval_days INT UNSIGNED NOT NULL DEFAULT 1,
    PRIMARY KEY (user_id,topic_id),
    INDEX (user_id,due_on),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (topic_id) REFERENCES topics(id)
) ENGINE=InnoDB;

CREATE TABLE completed_stages (
    user_id INT UNSIGNED NOT NULL,
    stage_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (user_id, stage_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (stage_id) REFERENCES stages(id)
) ENGINE=InnoDB;

START TRANSACTION;
INSERT INTO stages (id,position,title) VALUES (1,1,'Деревянный');
INSERT INTO topics (id,title) VALUES ('1', 'Что изучает физика?');
INSERT INTO lessons (id,stage_id,topic_id,position,title,pass_count) VALUES ('1', '1', '1', '1', 'Что изучает физика?', '2');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('1', '1', 'Лёд на кухне', 'На столе лежит кубик льда. Через несколько минут под ним появится лужица. Изменение, которое можно наблюдать, физики называют явлением.');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('1', '2', 'Как проверить догадку', 'Предположим, в тёплой комнате лёд тает быстрее. Возьми два одинаковых кубика, поставь один в тепло, другой в прохладу и сравни время таяния.');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('1', '3', 'Меняй одно условие', 'Если взять кубики разного размера, будет трудно понять причину разницы. В опыте старайся менять только то условие, которое проверяешь.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('1', '1', 'choice', 'Что изучает физика?', '["Только растения", "Явления природы и свойства материи", "Только историю", "Только числа"]', '["Явления природы и свойства материи"]', '', 'Вспомни, что общего у падения мяча и таяния льда.', 'Физика изучает природные явления и общие законы природы.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('1', '2', 'choice', 'Как проверяют физические гипотезы?', '["Экспериментом", "Голосованием", "По цвету", "Случайно"]', '["Экспериментом"]', '', 'Как получить данные для сравнения с прогнозом?', 'Эксперимент позволяет проверить предположение.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('1', '3', 'choice', 'Как называется целенаправленное изучение явления?', '["Наблюдение", "Фантазия", "Отдых", "Рисование"]', '["Наблюдение"]', '', 'Учёный следит за процессом и записывает изменения.', 'Наблюдение — один из методов физического исследования.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('1', '4', 'choice', 'Что является физическим явлением?', '["Таяние льда", "Название города", "Слово в книге", "Номер страницы"]', '["Таяние льда"]', '', 'Ищи процесс, при котором что-то меняется.', 'Таяние — изменение агрегатного состояния вещества.');
INSERT INTO topics (id,title) VALUES ('2', 'Физические тела и вещества');
INSERT INTO lessons (id,stage_id,topic_id,position,title,pass_count) VALUES ('2', '1', '2', '2', 'Физические тела и вещества', '2');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('2', '1', 'Что лежит на столе?', 'Стакан и ложка — отдельные предметы. В физике каждый такой предмет называют телом. У тела можно измерить массу и размеры.');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('2', '2', 'Один материал, разные тела', 'Из алюминия делают ложки и банки. Предметы разные, а название вещества одно. Сама ложка может быть сделана и из другого вещества.');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('2', '3', 'Задай два вопроса', '«Какой это предмет?» помогает узнать тело. «Из чего он сделан?» помогает назвать вещество. Капля — отдельное тело, вода — вещество.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('2', '1', 'choice', 'Что такое физическое тело?', '["Отдельный предмет", "Единица времени", "Формула", "Скорость"]', '["Отдельный предмет"]', '', 'Попробуй назвать предмет целиком.', 'Тело — отдельный предмет, имеющий форму и объём.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('2', '2', 'choice', 'Из чего сделана медная проволока?', '["Из скорости", "Из меди", "Из температуры", "Из света"]', '["Из меди"]', '', 'Какое слово описывает материал проволоки?', 'Медь — вещество, из которого изготовлена проволока.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('2', '3', 'choice', 'Что из списка является веществом?', '["Стол", "Стакан", "Алюминий", "Мяч"]', '["Алюминий"]', '', 'Спроси: из чего можно изготовить предмет?', 'Алюминий — вещество.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('2', '4', 'choice', 'Что является физическим телом?', '["Железо", "Вода", "Капля воды", "Кислород"]', '["Капля воды"]', '', 'Ищи отдельный предмет или порцию вещества.', 'Капля воды — отдельное тело.');
INSERT INTO topics (id,title) VALUES ('3', 'Физические величины');
INSERT INTO lessons (id,stage_id,topic_id,position,title,pass_count) VALUES ('3', '1', '3', '3', 'Физические величины', '2');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('3', '1', 'Как сравнить рюкзаки', 'Два одинаковых на вид рюкзака могут иметь разную массу. Масса — физическая величина, то есть свойство, которое можно измерить.');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('3', '2', 'Число вместе с единицей', 'Весы показали 3 кг. Число 3 говорит, сколько единиц получилось, а кг указывает выбранную единицу. Длина того же рюкзака может составлять 40 см.');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('3', '3', 'Подбирай прибор', 'Для длины понадобится линейка, для времени — часы, для температуры — термометр. Записывай единицу рядом с каждым результатом.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('3', '1', 'choice', 'Что измеряют в килограммах?', '["Время", "Массу", "Длину", "Температуру"]', '["Массу"]', '', 'Подумай, какую величину показывают весы.', 'Килограмм — единица массы.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('3', '2', 'choice', 'В чём измеряют время в системе СИ?', '["В метрах", "В секундах", "В литрах", "В ньютонах"]', '["В секундах"]', '', 'В каких единицах работает секундомер?', 'Основная единица времени — секунда.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('3', '3', 'choice', 'Какая величина описывает протяжённость?', '["Длина", "Масса", "Сила", "Мощность"]', '["Длина"]', '', 'Что измеряет рулетка?', 'Длина характеризует протяжённость.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('3', '4', 'choice', 'Что необходимо для измерения величины?', '["Единица и прибор", "Только мнение", "Цвет", "Музыка"]', '["Единица и прибор"]', '', 'С чем сравнивают измеряемое свойство?', 'Измерение сравнивает величину с выбранной единицей.');
INSERT INTO topics (id,title) VALUES ('4', 'Измерение длины');
INSERT INTO lessons (id,stage_id,topic_id,position,title,pass_count) VALUES ('4', '1', '4', '4', 'Измерение длины', '2');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('4', '1', 'Поместится ли полка?', 'Чтобы подобрать полку для ниши, измерь расстояние между стенками. Для комнаты удобна рулетка, для небольшого предмета подойдёт линейка.');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('4', '2', 'Если ноль стёрся', 'Один край карандаша оказался на отметке 2 см, другой на 14 см. Длина равна разности показаний, то есть 12 см.');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('4', '3', 'Переведи метры', 'В метре 100 сантиметров. Умножь длину в метрах на 100, чтобы записать её в сантиметрах. Полка длиной 0,8 м занимает 80 см.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('4', '1', 'choice', 'Основная единица длины СИ?', '["Килограмм", "Метр", "Секунда", "Ампер"]', '["Метр"]', '', 'Сантиметр — сотая часть этой единицы.', 'Метр — основная единица длины.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('4', '2', 'choice', 'Сколько сантиметров в одном метре?', '["10", "100", "1000", "На 1"]', '["100"]', '', 'Приставка «санти» означает сотую долю.', '1 м = 100 см.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('4', '3', 'choice', 'Чем удобнее измерить длину комнаты?', '["Рулеткой", "Весами", "Часами", "Термометром"]', '["Рулеткой"]', '', 'Прибор должен охватить несколько метров.', 'Рулетка подходит для измерения больших длин.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('4', '4', 'number', 'Полка длиной 1,25 м. Сколько это сантиметров?', '[]', '["125"]', 'см', 'Умножь 1,25 на 100.', '1,25 × 100 = 125 см.');
INSERT INTO topics (id,title) VALUES ('5', 'Масса и её измерение');
INSERT INTO lessons (id,stage_id,topic_id,position,title,pass_count) VALUES ('5', '1', '5', '5', 'Масса и её измерение', '2');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('5', '1', 'Пустая и полная тележки', 'Полную тележку труднее разогнать тем же толчком. Масса характеризует инертность тела. Для измерения массы используют весы.');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('5', '2', 'Взвесь крупу', 'Чаша с крупой имеет массу 850 г, сама чаша — 250 г. Вычти массу посуды и получишь 600 г крупы.');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('5', '3', 'Сравни в одних единицах', 'Один килограмм содержит 1000 г. Пакет массой 0,6 кг и пакет массой 600 г уравновесят друг друга.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('5', '1', 'choice', 'В чём измеряется масса в СИ?', '["Ньютонах", "Килограммах", "Метрах", "Секундах"]', '["Килограммах"]', '', 'Вспомни обозначение кг.', 'Единица массы — килограмм.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('5', '2', 'choice', 'Какой прибор измеряет массу?', '["Весы", "Линейка", "Компас", "Секундомер"]', '["Весы"]', '', 'Нужно сравнить массы, как при покупке крупы.', 'Массу измеряют весами.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('5', '3', 'choice', 'Сколько граммов в килограмме?', '["10", "100", "1000", "10000"]', '["1000"]', '', 'Приставка «кило» означает тысячу.', '1 кг = 1000 г.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('5', '4', 'number', 'Переведи 750 г в килограммы.', '[]', '["0.75"]', 'кг', 'Раздели число граммов на тысячу.', '750 / 1000 = 0,75 кг.');
INSERT INTO topics (id,title) VALUES ('6', 'Время и секундомер');
INSERT INTO lessons (id,stage_id,topic_id,position,title,pass_count) VALUES ('6', '1', '6', '6', 'Время и секундомер', '2');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('6', '1', 'Сколько длился забег?', 'На часах можно узнать момент старта. Чтобы измерить промежуток от старта до финиша, удобно включить секундомер.');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('6', '2', 'Вычти начало', 'На видеозаписи бегун стартовал на отметке 8 секунд и финишировал на отметке 23 секунды. Забег длился 23 − 8 = 15 секунд.');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('6', '3', 'Минуты и секунды', 'В минуте 60 секунд. Полторы минуты — это минута и ещё половина минуты, всего 60 + 30 = 90 секунд.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('6', '1', 'choice', 'Единица времени СИ?', '["Метр", "Секунда", "Килограмм", "Паскаль"]', '["Секунда"]', '', 'Подумай о самом коротком обычном делении часов.', 'Секунда — основная единица времени.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('6', '2', 'choice', 'Чем измерить время забега?', '["Секундомером", "Весами", "Линейкой", "Термометром"]', '["Секундомером"]', '', 'Нужен промежуток между стартом и финишем.', 'Секундомер измеряет промежутки времени.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('6', '3', 'number', 'Сколько секунд в двух с половиной минутах?', '[]', '["150"]', 'с', 'В двух минутах 120 секунд. Прибавь половину минуты.', '2,5 × 60 = 150 с.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('6', '4', 'choice', 'Что показывает длительность события?', '["Время", "Масса", "Длина", "Объём"]', '["Время"]', '', 'Какую величину измеряют часы?', 'Длительность характеризуется временем.');
INSERT INTO topics (id,title) VALUES ('7', 'Температура');
INSERT INTO lessons (id,stage_id,topic_id,position,title,pass_count) VALUES ('7', '1', '7', '7', 'Температура', '2');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('7', '1', 'Остыл ли чай?', 'Ощущение тепла зависит даже от того, держал ли ты перед этим холодный стакан. Термометр позволяет сравнить температуру по шкале.');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('7', '2', 'Прочитай шкалу', 'Между отметками 20 и 30 °C пять равных промежутков. Каждый соответствует 2 °C. Вторая отметка после 20 означает 24 °C.');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('7', '3', 'Температура и её изменение', 'Если вода нагрелась с 18 до 25 °C, изменение составило 7 °C. В быту привычны градусы Цельсия, основная единица температуры в СИ — кельвин.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('7', '1', 'choice', 'Какой прибор измеряет температуру?', '["Термометр", "Весы", "Линейка", "Барометр"]', '["Термометр"]', '', 'Как узнать, остыл ли чай?', 'Температуру измеряют термометром.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('7', '2', 'choice', 'Единица температуры СИ?', '["Кельвин", "Метр", "Килограмм", "Ньютон"]', '["Кельвин"]', '', 'Вспомни единицу с обозначением K.', 'Кельвин — основная единица температуры.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('7', '3', 'choice', 'Что обычно происходит с водой при нагревании?', '["Она охлаждается", "Её температура растёт", "Масса исчезает", "Время останавливается"]', '["Её температура растёт"]', '', 'Рассмотри воду, которая ещё не закипела.', 'При нагревании температура воды обычно увеличивается.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('7', '4', 'choice', 'В чём часто измеряют температуру в быту?', '["В градусах Цельсия", "В метрах", "В ньютонах", "В килограммах"]', '["В градусах Цельсия"]', '', 'Посмотри, какая шкала у комнатного термометра.', 'Градусы Цельсия широко применяются в быту.');
INSERT INTO topics (id,title) VALUES ('8', 'Плотность вещества');
INSERT INTO lessons (id,stage_id,topic_id,position,title,pass_count) VALUES ('8', '1', '8', '8', 'Плотность вещества', '2');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('8', '1', 'Два одинаковых кубика', 'Деревянный и алюминиевый кубики одного объёма имеют разную массу. Плотность помогает сравнить вещества по массе одинакового объёма.');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('8', '2', 'Раздели массу на объём', 'Если образец объёмом 4 см³ имеет массу 12 г, на каждый см³ приходится 3 г. Плотность ρ = m/V равна 3 г/см³.');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('8', '3', 'Проверь единицу', 'Масса в граммах и объём в кубических сантиметрах дают г/см³. Если при том же объёме масса станет больше, вырастет и плотность.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('8', '1', 'formula', 'Запиши формулу плотности через m и V. Для ρ можно ввести rho.', '[]', '["ρ=m/V", "rho=m/V", "m/V"]', '', 'Массу распределяют по объёму.', 'ρ = m/V.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('8', '2', 'choice', 'Что обозначает m в формуле?', '["Массу", "Объём", "Время", "Силу"]', '["Массу"]', '', 'Какая величина измеряется в граммах?', 'm обозначает массу.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('8', '3', 'choice', 'Что обозначает V?', '["Скорость", "Объём", "Температуру", "Длину"]', '["Объём"]', '', 'Эту величину можно измерить в см³.', 'V обозначает объём.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('8', '4', 'number', 'Масса образца 5 г, объём 2 см³. Найди плотность.', '[]', '["2.5"]', 'г/см³', 'Раздели массу образца на объём.', '5 / 2 = 2,5 г/см³.');
INSERT INTO topics (id,title) VALUES ('9', 'Повторение основ');
INSERT INTO lessons (id,stage_id,topic_id,position,title,pass_count) VALUES ('9', '1', '9', '9', 'Повторение основ', '2');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('9', '1', 'Собери измерения', 'Чтобы узнать среднюю скорость игрушечной машины, отметь начало и конец пути. Измерь рулеткой путь, а секундомером — время движения.');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('9', '2', 'От пути ко скорости', 'Машинка проехала 6 м за 3 с. В среднем за секунду она проходила 2 м. Раздели весь путь s на всё время t и получишь v = s/t.');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('9', '3', 'Прочитай дробь', 'В записи м/с сверху метры пути, снизу секунды времени. Перед расчётом переведи сантиметры в метры, а минуты в секунды.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('9', '1', 'choice', 'Что изучает физика?', '["Природные явления", "Только языки", "Только карты", "Только музыку"]', '["Природные явления"]', '', 'Вспомни опыты со льдом.', 'Физика изучает природные явления и законы.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('9', '2', 'choice', 'Единица массы СИ?', '["Килограмм", "Метр", "Секунда", "Кельвин"]', '["Килограмм"]', '', 'Как обозначается единица кг?', 'Масса измеряется в килограммах.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('9', '3', 'formula', 'Запиши формулу средней скорости через путь s и время t.', '[]', '["v=s/t", "s/t"]', '', 'Сколько пути приходится на единицу времени?', 'v = s/t.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('9', '4', 'number', 'Машинка проехала 9 м за 6 с. Найди среднюю скорость.', '[]', '["1.5"]', 'м/с', 'Раздели весь путь на время.', '9 / 6 = 1,5 м/с.');
INSERT INTO topics (id,title) VALUES ('10', 'БОСС: испытание новичка');
INSERT INTO lessons (id,stage_id,topic_id,position,title,pass_count) VALUES ('10', '1', '10', '10', 'БОСС: испытание новичка', '3');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('10', '1', 'Опиши находку', 'Представь, что нужно описать кусок меди человеку, который его не видел. Назови тело и вещество, измерь размеры и массу, запиши единицы.');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('10', '2', 'Проверь плотность', 'Образец массой 18 г занимает 2 см³. Деление массы на объём даёт 9 г/см³. Число показывает массу одного кубического сантиметра образца.');
INSERT INTO theory_blocks (lesson_id,position,heading,body) VALUES ('10', '3', 'Подготовься к испытанию', 'Прочитай вопрос и реши, что требуется: назвать вещество, выбрать прибор или рассчитать величину. Для зачёта нужны три верных первых ответа из четырёх.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('10', '1', 'choice', 'Основная единица длины СИ?', '["Метр", "Секунда", "Килограмм", "Кельвин"]', '["Метр"]', '', 'Сантиметр — сотая часть этой единицы.', 'Метр — основная единица длины.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('10', '2', 'choice', 'Формула плотности?', '["ρ = m / V", "ρ = V / m", "ρ = m + V", "ρ = m × V"]', '["ρ = m / V"]', '', 'Раздели массу на объём.', 'Плотность равна массе, делённой на объём.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('10', '3', 'choice', 'Что измеряют секундомером?', '["Время", "Массу", "Длину", "Температуру"]', '["Время"]', '', 'Что меняется между стартом и финишем?', 'Секундомер измеряет время.');
INSERT INTO questions (lesson_id,position,kind,prompt,options_json,accepted_json,unit,hint,explanation) VALUES ('10', '4', 'choice', 'Что является веществом?', '["Медь", "Медная проволока", "Мяч", "Стол"]', '["Медь"]', '', 'Отдели название материала от названия предмета.', 'Медь — вещество, проволока — тело.');
COMMIT;
