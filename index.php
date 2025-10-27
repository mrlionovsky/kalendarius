<?php
// Authon: lionovska aka Leva
// https://github.com/mrlionovsky/ && http://lionovsky.us
// Это PHP 5.4 с заточкой под PHP-desktop v57.0 for Windows.
// КОД НЕ ПРЕДНАЗНАЧЕН ДЛЯ ИСПОЛЬЗОВАНИЯ НА СЕРВЕРЕ

// Лицензия: Creative Commons BY‑NC‑SA 4.0
// 1. Использовать этот код/программу можно только в некоммерческих целях.
// 2. При любом распространии (в том числе с изменениями) сохранять указание оригинального автора и эту лицензию.
// 3. Распространение разрешается свободно и бесплатно
// 4. Код предоставлен "как есть" без гарантий.

// Хранилище данных
$data_file = 'tasks.json';

// Функция для экранирования вывода
function escape($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Загрузка задач
function loadTasks() {
    global $data_file;
    if (file_exists($data_file)) {
        $data = file_get_contents($data_file);
        $tasks = json_decode($data, true);
        return is_array($tasks) ? $tasks : array();
    }
    return array();
}

// Сохранение задач
function saveTasks($tasks) {
    global $data_file;
    file_put_contents($data_file, json_encode($tasks));
}

// Функция для форматирования даты по-русски
function formatDate($date) {
    $months = array(
        '01' => 'января', '02' => 'февраля', '03' => 'марта', '04' => 'апреля',
        '05' => 'мая', '06' => 'июня', '07' => 'июля', '08' => 'августа',
        '09' => 'сентября', '10' => 'октября', '11' => 'ноября', '12' => 'декабря'
    );
    $parts = explode('-', $date);
    return $parts[2] . ' ' . $months[$parts[1]] . ' ' . $parts[0];
}

// Обработка действий
$tasks = loadTasks();
$view = isset($_GET['view']) ? $_GET['view'] : 'day';
$action = isset($_POST['action']) ? $_POST['action'] : '';

// Получаем параметры навигации
$nav_date = isset($_GET['nav_date']) ? $_GET['nav_date'] : date('Y-m-d');
$nav_month = isset($_GET['nav_month']) ? $_GET['nav_month'] : date('Y-m');
$nav_week = isset($_GET['nav_week']) ? $_GET['nav_week'] : date('Y-W');

// Переменная для редиректа после добавления задачи
$redirect_date = $nav_date;

// Переменные для редактирования задачи
$edit_task_id = isset($_GET['edit']) ? $_GET['edit'] : '';
$edit_task = null;
if ($edit_task_id) {
    foreach ($tasks as $task) {
        if ($task['id'] === $edit_task_id) {
            $edit_task = $task;
            break;
        }
    }
}

if ($action === 'add_task') {
    // Экранируем входящие данные перед сохранением
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $date = isset($_POST['date']) ? trim($_POST['date']) : '';
    $time = isset($_POST['time']) ? trim($_POST['time']) : '';
    
    // Если дата пустая - используем сегодняшнюю
    if (empty($date)) {
        $date = date('Y-m-d');
    } else {
        // Конвертируем из DD.MM.YYYY в YYYY-MM-DD
        $date_parts = explode('.', $date);
        if (count($date_parts) === 3) {
            $date = $date_parts[2] . '-' . $date_parts[1] . '-' . $date_parts[0];
        }
    }
    
    // Сохраняем дату для редиректа
    $redirect_date = $date;
    
    // Если время пустое - используем текущее время +1 час
    if (empty($time)) {
        $time = date('H:i', strtotime('+1 hour'));
    }
    
    // Базовая валидация
    if (empty($title)) {
        $error = "Название задачи не может быть пустым";
    } else {
        $new_task = array(
            'id' => uniqid(),
            'title' => $title,
            'description' => $description,
            'priority' => isset($_POST['priority']) ? $_POST['priority'] : 'medium',
            'date' => $date,
            'time' => $time
        );
        $tasks[] = $new_task;
        saveTasks($tasks);
        // Редирект на страницу дня с датой новой задачи
        header('Location: ?view=day&date=' . $redirect_date . '&nav_date=' . $redirect_date . '&nav_month=' . date('Y-m', strtotime($redirect_date)) . '&nav_week=' . date('Y-W', strtotime($redirect_date)));
        exit;
    }
}

if ($action === 'update_task') {
    $task_id = isset($_POST['task_id']) ? $_POST['task_id'] : '';
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $date = isset($_POST['date']) ? trim($_POST['date']) : '';
    $time = isset($_POST['time']) ? trim($_POST['time']) : '';
    
    // Конвертируем дату из DD.MM.YYYY в YYYY-MM-DD
    if (!empty($date)) {
        $date_parts = explode('.', $date);
        if (count($date_parts) === 3) {
            $date = $date_parts[2] . '-' . $date_parts[1] . '-' . $date_parts[0];
        }
    }
    
    // Базовая валидация
    if (empty($title)) {
        $error = "Название задачи не может быть пустым";
    } else {
        foreach ($tasks as &$task) {
            if ($task['id'] === $task_id) {
                $task['title'] = $title;
                $task['description'] = $description;
                $task['priority'] = isset($_POST['priority']) ? $_POST['priority'] : 'medium';
                $task['date'] = $date;
                $task['time'] = $time;
                break;
            }
        }
        saveTasks($tasks);
        header('Location: ?view=day&date=' . $date . '&nav_date=' . $date . '&nav_month=' . date('Y-m', strtotime($date)) . '&nav_week=' . date('Y-W', strtotime($date)));
        exit;
    }
}

if ($action === 'delete_task') {
    $task_id = isset($_POST['task_id']) ? $_POST['task_id'] : '';
    $current_date = isset($_POST['current_date']) ? $_POST['current_date'] : $nav_date;
    $new_tasks = array();
    foreach ($tasks as $task) {
        if ($task['id'] !== $task_id) {
            $new_tasks[] = $task;
        }
    }
    $tasks = $new_tasks;
    saveTasks($tasks);
    // Остаемся на текущей дате после удаления
    header('Location: ?view=' . $view . '&date=' . $current_date . '&nav_date=' . $current_date . '&nav_month=' . date('Y-m', strtotime($current_date)) . '&nav_week=' . date('Y-W', strtotime($current_date)));
    exit;
}

// Определяем активную кнопку
$day_active = $view === 'day' ? 'active' : '';
$week_active = $view === 'week' ? 'active' : '';
$month_active = $view === 'month' ? 'active' : '';

// Получаем выбранную дату для просмотра дня
$selected_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// Функции для навигации
function getPreviousWeek($week) {
    list($year, $week_num) = explode('-', $week);
    $date = new DateTime();
    $date->setISODate($year, $week_num);
    $date->modify('-1 week');
    return $date->format('Y-W');
}

function getNextWeek($week) {
    list($year, $week_num) = explode('-', $week);
    $date = new DateTime();
    $date->setISODate($year, $week_num);
    $date->modify('+1 week');
    return $date->format('Y-W');
}

function getPreviousMonth($month) {
    $date = DateTime::createFromFormat('Y-m', $month);
    $date->modify('-1 month');
    return $date->format('Y-m');
}

function getNextMonth($month) {
    $date = DateTime::createFromFormat('Y-m', $month);
    $date->modify('+1 month');
    return $date->format('Y-m');
}

// Генерируем даты для выпадающих списков
$current_year = date('Y');
$years = array();
for ($i = $current_year - 1; $i <= $current_year + 2; $i++) {
    $years[] = $i;
}

$months = array(
    '01' => 'Январь', '02' => 'Февраль', '03' => 'Март', '04' => 'Апрель',
    '05' => 'Май', '06' => 'Июнь', '07' => 'Июль', '08' => 'Август',
    '09' => 'Сентябрь', '10' => 'Октябрь', '11' => 'Ноябрь', '12' => 'Декабрь'
);

$days = array();
for ($i = 1; $i <= 31; $i++) {
    $days[sprintf('%02d', $i)] = $i;
}

// Определяем значения по умолчанию для формы
$default_date = date('Y-m-d');
$default_day = date('d');
$default_month = date('m');
$default_year = date('Y');
$default_hours = date('H', strtotime('+1 hour'));
$default_minutes = date('i');

// Если находимся на странице дня, используем выбранную дату
if ($view === 'day') {
    $default_date = $selected_date;
    $default_day = date('d', strtotime($selected_date));
    $default_month = date('m', strtotime($selected_date));
    $default_year = date('Y', strtotime($selected_date));
}

// Если редактируем задачу, используем её данные
if ($edit_task) {
    $default_date = $edit_task['date'];
    $default_day = date('d', strtotime($edit_task['date']));
    $default_month = date('m', strtotime($edit_task['date']));
    $default_year = date('Y', strtotime($edit_task['date']));
    list($default_hours, $default_minutes) = explode(':', $edit_task['time']);
}

$current_date = date('d.m.Y');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Деловой каледариус</title>
<style>
    body { 
        font-family: Arial, sans-serif; 
        margin: 8px; 
        background: #f5f5f5; 
        font-size: 13px;
    }
    .container { 
        max-width: 450px; 
        margin: 0 auto; 
        background: white; 
        padding: 12px; 
        border-radius: 6px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    .header { 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        margin-bottom: 12px; 
    }
    .header h1 {
        font-size: 16px;
        margin: 0;
    }
    .view-buttons { 
        display: flex;
        gap: 3px;
    }
    .view-buttons button { 
        padding: 6px 10px; 
        border: 1px solid #ddd; 
        background: white; 
        cursor: pointer; 
        font-size: 12px;
        border-radius: 4px;
    }
    .view-buttons button.active { 
        background: #007cba; 
        color: white; 
        border-color: #007cba;
    }
    .task-form { 
        background: #f9f9f9; 
        padding: 12px; 
        margin-top: 15px; 
        border-radius: 4px;
        border: 1px solid #eee;
    }
    .task-form h3 {
        margin: 0 0 10px 0;
        font-size: 14px;
    }
    .task-form input, .task-form textarea, .task-form select { 
        width: 100%; 
        padding: 6px; 
        margin: 3px 0; 
        border: 1px solid #ddd; 
        font-size: 13px;
        border-radius: 3px;
        box-sizing: border-box;
    }
    .task-form textarea {
        resize: vertical;
        min-height: 50px;
    }
    .task-form button { 
        background: #28a745; 
        color: white; 
        padding: 8px 14px; 
        border: none; 
        cursor: pointer; 
        font-size: 12px;
        border-radius: 4px;
    }
    .task-form button.cancel { 
        background: #6c757d; 
        margin-left: 8px; 
    }
    .calendar { 
        width: 100%; 
        border-collapse: collapse; 
        font-size: 12px;
    }
    .calendar th, .calendar td { 
        border: 1px solid #ddd; 
        padding: 6px; 
        text-align: center; 
    }
    .calendar th { 
        background: #f0f0f0; 
        font-weight: bold;
    }
    .calendar .has-tasks { 
        background: #fff3cd; 
        cursor: pointer; 
    }
    .calendar .today { 
        background: #d4edda !important; 
    }
    .task-list { 
        margin-top: 12px; 
        max-height: 350px;
        overflow-y: auto;
    }
    .task-item { 
        border: 1px solid #eee; 
        padding: 8px; 
        margin: 4px 0; 
        border-radius: 4px; 
        font-size: 13px;
    }
    .task-item.high { border-left: 4px solid #dc3545; }
    .task-item.medium { border-left: 4px solid #ffc107; }
    .task-item.low { border-left: 4px solid #28a745; }
    .task-actions { 
        float: right; 
        display: flex;
        gap: 4px;
    }
    .delete-btn { 
        background: #dc3545; 
        color: white; 
        border: none; 
        padding: 4px 8px; 
        cursor: pointer; 
        font-size: 11px;
        border-radius: 3px;
    }
    .edit-btn { 
        background: #007cba; 
        color: white; 
        border: none; 
        padding: 4px 8px; 
        cursor: pointer; 
        font-size: 11px;
        border-radius: 3px;
    }
    .date-navigation { 
        margin: 10px 0; 
        text-align: center; 
    }
    .date-navigation button { 
        padding: 5px 8px; 
        margin: 0 4px; 
        font-size: 12px;
        border: 1px solid #ddd;
        background: white;
        border-radius: 3px;
        cursor: pointer;
    }
    .date-navigation strong {
        font-size: 14px;
        margin: 0 6px;
    }
    .error { 
        background: #f8d7da; 
        color: #721c24; 
        padding: 8px; 
        border-radius: 4px; 
        margin-bottom: 10px; 
        font-size: 12px;
    }
    .content-area { 
        min-height: 250px; 
    }
    #datetimePreview { 
        margin-top: 8px; 
        padding: 8px; 
        background: #e9f7ef; 
        border-radius: 4px; 
        text-align: center; 
        font-weight: bold; 
        font-size: 13px;
    }
    .datetime-selects { 
        display: flex; 
        gap: 4px; 
    }
    .datetime-selects select { 
        flex: 1; 
    }
    .form-buttons { 
        display: flex; 
        justify-content: space-between; 
        margin-top: 10px; 
    }
    .compact-text {
        font-size: 12px;
        margin: 3px 0;
    }
    img {
        vertical-align: middle;
    }
	.about-link {
    text-align: center; 
    margin-top: 15px; 
    padding-top: 10px; 
    border-top: 1px solid #eee;
}
.about-link a {
    color: #666; 
    text-decoration: none; 
    font-size: 10px;
}
.about-link a:hover {
    color: #ff6b35;
}
</style></head>
<body>
    <div class="container">
        <div class="header">
            <h1><img src="star.gif" width="12" height="12">Календарь дел</h1>
            <div class="view-buttons">
                <button onclick="changeView('day')" class="<?php echo $day_active; ?>">День</button>
                <button onclick="changeView('week')" class="<?php echo $week_active; ?>">Неделя</button>
                <button onclick="changeView('month')" class="<?php echo $month_active; ?>">Месяц</button>
            </div>
        </div>

        <div class="content-area">
            <?php if ($view === 'day'): ?>
                <!-- Просмотр по дням -->
                <div class="date-navigation">
                    <button onclick="changeDate('<?php echo date('Y-m-d', strtotime($selected_date . ' -1 day')); ?>')">←</button>
                    <strong><img src="cal.gif" width="12" height="12"> <?php echo formatDate($selected_date); ?> <img src="cal.gif" width="12" height="12"></strong>
                    <button onclick="changeDate('<?php echo date('Y-m-d', strtotime($selected_date . ' +1 day')); ?>')">→</button>
                </div>
                
                <div class="task-list">
                    <?php
                    $day_tasks = array();
                    foreach ($tasks as $task) {
                        if ($task['date'] === $selected_date) {
                            $day_tasks[] = $task;
                        }
                    }
                    
                    // Сортируем задачи по времени
                    usort($day_tasks, function($a, $b) {
                        return strcmp($a['time'], $b['time']);
                    });
                    
                    if (empty($day_tasks)) {
                        echo "<p class='compact-text'>На этот день задач нет <img src='smile.gif' width='12' height='12'></p>";
                    } else {
                        foreach ($day_tasks as $task) {
                            // Экранируем ВСЕ данные перед выводом
                            $task_id = escape($task['id']);
                            $task_title = escape($task['title']);
                            $task_time = escape($task['time']);
                            $task_description = escape($task['description']);
                            $task_priority = escape($task['priority']);
                            
                            echo "
                            <div class='task-item {$task_priority}'>
                                <strong>{$task_title}</strong> 
                                <span style='color: #666;'><img src='clock.gif' width='10' height='10'> {$task_time}</span>
                                <div class='task-actions'>
                                    <button onclick=\"editTask('{$task_id}')\" class='edit-btn'>[ред.]</button>
                                    <form method='POST' style='display:inline;'>
                                        <input type='hidden' name='action' value='delete_task'>
                                        <input type='hidden' name='task_id' value='{$task_id}'>
                                        <input type='hidden' name='current_date' value='{$selected_date}'>
                                        <button type='submit' class='delete-btn'>[X]</button>
                                    </form>
                                </div>
                                <br>";
                            if (!empty($task['description'])) {
                                echo "<small class='compact-text'>{$task_description}</small>";
                            }
                            echo "</div>";
                        }
                    }
                    ?>
                </div>

            <?php elseif ($view === 'week'): ?>
                <!-- Календарь на неделю -->
                <div class="date-navigation">
                    <button onclick="navigateWeek('<?php echo getPreviousWeek($nav_week); ?>')">←</button>
                    <?php
                    list($year, $week_num) = explode('-', $nav_week);
                    $date = new DateTime();
                    $date->setISODate($year, $week_num);
                    $monday = $date->format('d.m.Y');
                    $sunday = $date->modify('+6 days')->format('d.m.Y');
                    ?>
                    <strong><img src="cal.gif" width="12" height="12"> Неделя: <?php echo $monday; ?> - <?php echo $sunday; ?> <img src="cal.gif" width="12" height="12"></strong>
                    <button onclick="navigateWeek('<?php echo getNextWeek($nav_week); ?>')">→</button>
                </div>
                
                <table class="calendar">
                    <tr>
                        <th>Пн</th><th>Вт</th><th>Ср</th><th>Чт</th><th>Пт</th><th>Сб</th><th>Вс</th>
                    </tr>
                    <tr>
                        <?php
                        $date = new DateTime();
                        $date->setISODate($year, $week_num);
                        $monday = $date->format('Y-m-d');
                        
                        for ($i = 0; $i < 7; $i++) {
                            $current_date = date('Y-m-d', strtotime($monday . " +$i days"));
                            $day_tasks = array();
                            foreach ($tasks as $task) {
                                if ($task['date'] === $current_date) {
                                    $day_tasks[] = $task;
                                }
                            }
                            $has_tasks = !empty($day_tasks) ? 'has-tasks' : '';
                            $is_today = $current_date === date('Y-m-d') ? 'today' : '';
                            $escaped_date = escape($current_date);
                            echo "<td class='$has_tasks $is_today' onclick=\"viewDay('$escaped_date')\" style='cursor: pointer;'>";
                            echo date('d', strtotime($current_date));
                            if (!empty($day_tasks)) {
                                echo "<br><small>(" . count($day_tasks) . ")</small>";
                            }
                            echo "</td>";
                        }
                        ?>
                    </tr>
                </table>

            <?php elseif ($view === 'month'): ?>
                <!-- Календарь на месяц -->
                <div class="date-navigation">
                    <button onclick="navigateMonth('<?php echo getPreviousMonth($nav_month); ?>')">←</button>
                    <?php
                    $date = DateTime::createFromFormat('Y-m', $nav_month);
                    $month_name = $months[$date->format('m')];
                    $year = $date->format('Y');
                    ?>
                    <strong><img src="cal.gif" width="12" height="12"> <?php echo $month_name . ' ' . $year; ?> <img src="cal.gif" width="12" height="12"></strong>
                    <button onclick="navigateMonth('<?php echo getNextMonth($nav_month); ?>')">→</button>
                </div>
                
                <table class="calendar">
                    <tr>
                        <th>Пн</th><th>Вт</th><th>Ср</th><th>Чт</th><th>Пт</th><th>Сб</th><th>Вс</th>
                    </tr>
                    <?php
                    $first_day = $nav_month . '-01';
                    $last_day = date('Y-m-t', strtotime($first_day));
                    $start_day = date('N', strtotime($first_day));
                    
                    echo "<tr>";
                    // Пустые ячейки перед первым числом
                    for ($i = 1; $i < $start_day; $i++) {
                        echo "<td></td>";
                    }
                    
                    // Дни месяца
                    for ($day = 1; $day <= date('t', strtotime($first_day)); $day++) {
                        $current_date = $nav_month . '-' . sprintf('%02d', $day);
                        $day_tasks = array();
                        foreach ($tasks as $task) {
                            if ($task['date'] === $current_date) {
                                $day_tasks[] = $task;
                            }
                        }
                        $has_tasks = !empty($day_tasks) ? 'has-tasks' : '';
                        $is_today = $current_date === date('Y-m-d') ? 'today' : '';
                        $escaped_date = escape($current_date);
                        
                        echo "<td class='$has_tasks $is_today' onclick=\"viewDay('$escaped_date')\" style='cursor: pointer;'>";
                        echo $day;
                        if (!empty($day_tasks)) {
                            echo "<br><small>(" . count($day_tasks) . ")</small>";
                        }
                        echo "</td>";
                        
                        // Новая строка в воскресенье
                        if (date('N', strtotime($current_date)) == 7) {
                            echo "</tr><tr>";
                        }
                    }
                    echo "</tr>";
                    ?>
                </table>
            <?php endif; ?>
        </div>

        <!-- Форма добавления/редактирования задачи -->
        <div class="task-form">
            <?php if ($edit_task): ?>
                <h3><img src="edit_head.gif" width="12" height="12"> Редактировать задачу</h3>
            <?php else: ?>
                <h3><img src="add_head.gif" width="12" height="12"> Добавить задачу</h3>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="error"><?php echo escape($error); ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <?php if ($edit_task): ?>
                    <input type="hidden" name="action" value="update_task">
                    <input type="hidden" name="task_id" value="<?php echo escape($edit_task['id']); ?>">
                <?php else: ?>
                    <input type="hidden" name="action" value="add_task">
                <?php endif; ?>
                
                <input type="text" name="title" placeholder="Название задачи" 
                       value="<?php echo $edit_task ? escape($edit_task['title']) : (isset($_POST['title']) ? escape($_POST['title']) : ''); ?>" required>
                
                <textarea name="description" placeholder="Описание (необязательно)" rows="2"><?php 
                    echo $edit_task ? escape($edit_task['description']) : (isset($_POST['description']) ? escape($_POST['description']) : '');
                ?></textarea>
                
                <select name="priority" style="margin-bottom: 6px;">
                    <option value="low" <?php echo (($edit_task && $edit_task['priority'] == 'low') || (isset($_POST['priority']) && $_POST['priority'] == 'low')) ? 'selected' : ''; ?>>[!] Низкий</option>
                    <option value="medium" <?php echo ((!$edit_task && !isset($_POST['priority'])) || ($edit_task && $edit_task['priority'] == 'medium') || (isset($_POST['priority']) && $_POST['priority'] == 'medium')) ? 'selected' : ''; ?>>[!!] Средний</option>
                    <option value="high" <?php echo (($edit_task && $edit_task['priority'] == 'high') || (isset($_POST['priority']) && $_POST['priority'] == 'high')) ? 'selected' : ''; ?>>[!!!] Высокий</option>
                </select>

                <div class="datetime-selects">
                    <select name="day" onchange="updateDate()">
                        <?php foreach ($days as $value => $name): ?>
                            <option value="<?php echo $value; ?>" <?php echo ($value == $default_day) ? 'selected' : ''; ?>>
                                <?php echo $name; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    
                    <select name="month" onchange="updateDate()">
                        <?php foreach ($months as $value => $name): ?>
                            <option value="<?php echo $value; ?>" <?php echo ($value == $default_month) ? 'selected' : ''; ?>>
                                <?php echo $name; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    
                    <select name="year" onchange="updateDate()">
                        <?php foreach ($years as $year): ?>
                            <option value="<?php echo $year; ?>" <?php echo ($year == $default_year) ? 'selected' : ''; ?>>
                                <?php echo $year; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="datetime-selects" style="margin-top: 3px;">
                    <select name="hours" onchange="updateTime()">
                        <?php for ($i = 0; $i < 24; $i++): 
                            $hour = sprintf('%02d', $i);
                        ?>
                            <option value="<?php echo $hour; ?>" <?php echo ($hour == $default_hours) ? 'selected' : ''; ?>>
                                <?php echo $hour; ?> ч
                            </option>
                        <?php endfor; ?>
                    </select>
                    
                    <select name="minutes" onchange="updateTime()">
                        <?php for ($i = 0; $i < 60; $i += 5): 
                            $minute = sprintf('%02d', $i);
                        ?>
                            <option value="<?php echo $minute; ?>" <?php echo ($minute == $default_minutes) ? 'selected' : ''; ?>>
                                <?php echo $minute; ?> м
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <input type="hidden" name="date" id="combinedDate" value="<?php echo date('d.m.Y', strtotime($default_date)); ?>">
                <input type="hidden" name="time" id="combinedTime" value="<?php echo $default_hours . ':' . $default_minutes; ?>">
                
                <div id="datetimePreview"></div>
                
                <div class="form-buttons">
                    <?php if ($edit_task): ?>
                        <button type="submit"><img src="add.gif" width="12" height="12"> Сохранить</button>
                        <button type="button" class="cancel" onclick="cancelEdit()">Отмена</button>
                    <?php else: ?>
                        <button type="submit" style="width: 100%;"><img src="add.gif" width="12" height="12"> Добавить</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
			    
		<div style="text-align: center; margin-top: 15px; padding-top: 10px; border-top: 1px solid #eee;">
        <a href="about.php" style="color: #666; text-decoration: none; font-size: 8px;">О программе</a>
    </div>
    </div>

    <script>
        function changeView(view) {
            window.location.href = '?view=' + view + '&nav_date=<?php echo $nav_date; ?>&nav_month=<?php echo $nav_month; ?>&nav_week=<?php echo $nav_week; ?>';
        }
        
        function changeDate(date) {
            window.location.href = '?view=day&date=' + encodeURIComponent(date) + '&nav_date=' + encodeURIComponent(date) + '&nav_month=' + encodeURIComponent('<?php echo date('Y-m', strtotime($nav_date)); ?>') + '&nav_week=' + encodeURIComponent('<?php echo date('Y-W', strtotime($nav_date)); ?>');
        }
        
        function viewDay(date) {
            window.location.href = '?view=day&date=' + encodeURIComponent(date) + '&nav_date=' + encodeURIComponent(date) + '&nav_month=' + encodeURIComponent('<?php echo date('Y-m', strtotime($nav_date)); ?>') + '&nav_week=' + encodeURIComponent('<?php echo date('Y-W', strtotime($nav_date)); ?>');
        }
        
        function navigateWeek(week) {
            window.location.href = '?view=week&nav_week=' + encodeURIComponent(week) + '&nav_date=<?php echo $nav_date; ?>&nav_month=<?php echo $nav_month; ?>';
        }
        
        function navigateMonth(month) {
            window.location.href = '?view=month&nav_month=' + encodeURIComponent(month) + '&nav_date=<?php echo $nav_date; ?>&nav_week=<?php echo $nav_week; ?>';
        }
        
        function editTask(taskId) {
            window.location.href = '?view=day&date=<?php echo $selected_date; ?>&edit=' + encodeURIComponent(taskId);
        }
        
        function cancelEdit() {
            window.location.href = '?view=day&date=<?php echo $selected_date; ?>';
        }

        function updateDate() {
            var day = document.querySelector('select[name="day"]').value;
            var month = document.querySelector('select[name="month"]').value;
            var year = document.querySelector('select[name="year"]').value;
            document.getElementById('combinedDate').value = day + '.' + month + '.' + year;
            updatePreview();
        }

        function updateTime() {
            var hours = document.querySelector('select[name="hours"]').value;
            var minutes = document.querySelector('select[name="minutes"]').value;
            document.getElementById('combinedTime').value = hours + ':' + minutes;
            updatePreview();
        }

        function updatePreview() {
            var dateInput = document.getElementById('combinedDate');
            var timeInput = document.getElementById('combinedTime');
            var previewElement = document.getElementById('datetimePreview');
            
            if (dateInput && timeInput && previewElement) {
                var date = dateInput.value;
                var time = timeInput.value;
                
                if (date.includes('.')) {
                    var parts = date.split('.');
                    if (parts.length === 3) {
                        var months = ['января', 'февраля', 'марта', 'апреля', 'мая', 'июня', 
                                     'июля', 'августа', 'сентября', 'октября', 'ноября', 'декабря'];
                        date = parts[0] + ' ' + months[parseInt(parts[1]) - 1] + ' ' + parts[2];
                    }
                }
                
                previewElement.textContent = '📅 ' + date + ' 🕒 ' + time;
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            updatePreview();
            
            <?php if (isset($_POST['action']) && ($_POST['action'] === 'add_task' || $_POST['action'] === 'update_task')): ?>
            document.querySelector('.task-form').scrollIntoView({ behavior: 'smooth' });
            <?php endif; ?>
        });
    </script>
</body>
</html>