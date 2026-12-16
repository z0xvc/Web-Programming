CREATE DATABASE IF NOT EXISTS site CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE site;

CREATE TABLE IF NOT EXISTS news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    email VARCHAR(191) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO news (title,content,created_at) VALUES
('Открыта лаборатория изучения почв','В колледже открылась учебная лаборатория: студенты сравнивают состав почв и ведут электронный журнал наблюдений.','2026-12-01 10:00:00'),
('Городской фестиваль науки собрал школьников','В городском центре образования прошли опыты по физике и химии. Участники обсудили способы безопасного повторения экспериментов.','2026-12-02 10:00:00'),
('Региональный грант на мониторинг рек','Исследователи региона получили поддержку для измерения качества речной воды. Результаты будут доступны в открытом каталоге.','2026-12-03 10:00:00'),
('Студенты собрали датчик влажности','Команда колледжа разработала датчик для учебной теплицы. Устройство помогает сравнивать режимы полива и расход воды.','2026-12-04 10:00:00'),
('Научная библиотека открыла вечер лекторов','Городская библиотека приглашает на обсуждение научных открытий. Первая встреча посвящена наблюдению за ночным небом.','2026-12-05 10:00:00'),
('Экспедиция изучила редкие растения','Ботаники составили карту наблюдений за редкими растениями региона. Для каждой точки сохранены фотографии и описание условий.','2026-12-06 10:00:00');
