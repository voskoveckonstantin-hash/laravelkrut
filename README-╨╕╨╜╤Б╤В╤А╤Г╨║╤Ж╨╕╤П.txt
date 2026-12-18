ЛПР №18 — Laravel, вариант 5 «Школа»
====================================

ПЕРСОНАЛЬНЫЕ ПАРАМЕТРЫ (N = 5)
------------------------------
V = 5
SLUG = voskovets
PORT = 8105
ITEMS = 7
CODE_L = 3
CODE_D = 3
DB = lpr_voskovets (понадобится в ЛПР №19)

Предметная область по таблице вариантов:
SchoolClass — класс (name, year)
Pupil — ученик (full_name, birth_date, email, average_score, has_benefit)
Club — кружок (сущность для связи многие-ко-многим в следующих работах)

1. УСТАНОВКА В OSPanel
----------------------
1) Распакуйте папку lpr18-osPanel в C:\OSPanel\home\lpr18-voskovets\
2) Откройте OSPanel и включите PHP 8.3 или 8.4.
3) Откройте консоль OSPanel и перейдите в папку проекта:
   cd C:\OSPanel\home\lpr18-voskovets
4) Установите Laravel и зависимости:
   composer install
5) Создайте файл .env:
   copy .env.example .env
   Если .env уже существует, эту команду повторять не нужно.
6) Создайте ключ приложения:
   php artisan key:generate
7) Очистите кэш конфигурации:
   php artisan config:clear
8) Запустите сервер на персональном порту:
   php artisan serve --port=8105
9) Откройте в браузере:
   http://127.0.0.1:8105

Остановить сервер: Ctrl+C в окне консоли.

2. ЧТО ПРОВЕРИТЬ
----------------
Каталог:       http://127.0.0.1:8105/catalog
Карточка:      http://127.0.0.1:8105/catalog/1
По коду:       http://127.0.0.1:8105/catalog/code/PUP-001
Фильтр класса: http://127.0.0.1:8105/catalog/class/9А
Форма:         http://127.0.0.1:8105/feedback
Приветствие:   http://127.0.0.1:8105/hello/Константин

3. ЧТО ГДЕ НАХОДИТСЯ
--------------------
routes/web.php                              маршруты
config/lab.php                              настройки лабораторной
app/Http/Controllers/CatalogController.php каталог и карточка ученика
app/Http/Controllers/PageController.php    форма обратной связи
resources/views/layouts/app.blade.php      общий макет и подвал
resources/views/catalog/index.blade.php    список учеников
resources/views/catalog/show.blade.php     карточка ученика
resources/views/feedback.blade.php         POST-форма
.env                                       настройки проекта

4. ПЕРЕД ПОКАЗОМ ПРЕПОДАВАТЕЛЮ
-----------------------------
В .env укажите настоящий код занятия в LAB_CODE (его преподаватель пишет на доске).
Проверьте LAB_STUDENT и LAB_GROUP — при необходимости исправьте на свои данные.
После изменения .env выполните:
   php artisan config:clear

5. GIT
-----
Настройте свои данные Git:
   git config user.name "Фамилия Имя"
   git config user.email "ваша_почта@example.com"

После выполнения соответствующих пунктов работы делайте коммиты. В конце:
   git log --date=iso --stat > git-log-lpr18.txt

Примечание: в ЛПР №18 данные учеников находятся во временном массиве. База данных
и модели относятся к следующей работе ЛПР №19.
