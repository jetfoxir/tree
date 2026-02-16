<!DOCTYPE html>
<html dir="ltr" lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نمایش ساختار درختی پوشه‌ها</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Vazir', 'Tahoma', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        h1 {
            color: #333;
            margin-bottom: 20px;
            text-align: center;
            font-size: 24px;
        }
        
        .input-group {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
        }
        
        .input-group input {
            flex: 1;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
            direction: ltr;
        }
        
        .input-group input:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .input-group button {
            padding: 12px 25px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: background 0.3s;
        }
        
        .input-group button:hover {
            background: #5a67d8;
        }
        
        .tree-container {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            max-height: 500px;
            overflow-y: auto;
            border: 1px solid #e0e0e0;
        }
        
        .path-info {
            background: #e3f2fd;
            color: #1565c0;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            direction: ltr;
            word-break: break-all;
        }
        
        .tree {
            font-family: 'Consolas', 'Monaco', monospace;
            font-size: 14px;
            line-height: 1.8;
            direction: ltr;
        }
        
        .tree-item {
            margin: 2px 0;
            white-space: pre;
        }
        
        .folder {
            color: #0288d1;
            font-weight: bold;
        }
        
        .file {
            color: #2e7d32;
        }
        
        .folder-icon, .file-icon {
            display: inline-block;
            width: 20px;
            text-align: center;
            margin-right: 5px;
        }
        
        .error {
            background: #ffebee;
            color: #c62828;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-right: 4px solid #c62828;
        }
        
        .loading {
            display: none;
            text-align: center;
            padding: 20px;
        }
        
        .loading.active {
            display: block;
        }
        
        .separator {
            text-align: center;
            margin: 15px 0;
            color: #999;
            letter-spacing: 2px;
        }
        
        .stats {
            margin-top: 15px;
            padding: 10px;
            background: #fff3e0;
            border-radius: 8px;
            color: #e65100;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📁 نمایش ساختار درختی پوشه‌ها</h1>
        
        <form method="POST" action="" class="input-group">
            <input type="text" 
                   name="folder_path" 
                   placeholder="مثال: /home/user/documents یا C:\xampp\htdocs" 
                   value="<?php echo isset($_POST['folder_path']) ? htmlspecialchars($_POST['folder_path']) : ''; ?>"
                   required>
            <button type="submit">نمایش ساختار</button>
        </form>
        
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['folder_path'])) {
            $path = trim($_POST['folder_path']);
            
            echo '<div class="path-info">📂 مسیر: ' . htmlspecialchars($path) . '</div>';
            
            if (!is_dir($path)) {
                echo '<div class="error">❌ خطا: مسیر وارد شده معتبر نیست یا یک پوشه نمی‌باشد!</div>';
            } else {
                echo '<div class="tree-container">';
                echo '<div class="tree">';
                
                $treeStructure = getFolderTree($path);
                echo $treeStructure;
                
                echo '</div>';
                echo '<div class="separator">•••</div>';
                
                // آمار
                $stats = getFolderStats($path);
                echo '<div class="stats">';
                echo '📊 آمار: ' . $stats['folders'] . ' پوشه و ' . $stats['files'] . ' فایل';
                echo '</div>';
                
                echo '</div>';
            }
        }
        ?>
        
        <div style="margin-top: 20px; text-align: center; color: #666; font-size: 12px;">
            <span>برای کپی کردن، متن را انتخاب کنید و Ctrl+C بزنید</span>
        </div>
    </div>
</body>
</html>

<?php
function getFolderTree($path, $prefix = '', $isLast = true) {
    $output = '';
    
    if (!is_dir($path)) {
        return $output;
    }
    
    $items = scandir($path);
    $items = array_diff($items, array('.', '..'));
    
    // جدا کردن پوشه‌ها و فایل‌ها
    $folders = [];
    $files = [];
    
    foreach ($items as $item) {
        $fullPath = $path . DIRECTORY_SEPARATOR . $item;
        if (is_dir($fullPath)) {
            $folders[] = $item;
        } else {
            $files[] = $item;
        }
    }
    
    // مرتب‌سازی
    sort($folders, SORT_STRING | SORT_FLAG_CASE);
    sort($files, SORT_STRING | SORT_FLAG_CASE);
    
    $allItems = array_merge($folders, $files);
    $totalItems = count($allItems);
    
    for ($i = 0; $i < $totalItems; $i++) {
        $item = $allItems[$i];
        $fullPath = $path . DIRECTORY_SEPARATOR . $item;
        $isLastItem = ($i == $totalItems - 1);
        
        $output .= htmlspecialchars($prefix);
        
        if ($isLastItem) {
            $output .= "└── ";
            $newPrefix = $prefix . "    ";
        } else {
            $output .= "├── ";
            $newPrefix = $prefix . "│   ";
        }
        
        if (is_dir($fullPath)) {
            $output .= '<span class="folder">📁 ' . htmlspecialchars($item) . '</span>';
        } else {
            // نمایش پسوند فایل
            $extension = pathinfo($item, PATHINFO_EXTENSION);
            $icon = getFileIcon($extension);
            $output .= '<span class="file">' . $icon . ' ' . htmlspecialchars($item) . '</span>';
        }
        
        $output .= "\n";
        
        if (is_dir($fullPath)) {
            $output .= getFolderTree($fullPath, $newPrefix, $isLastItem);
        }
    }
    
    return $output;
}

function getFolderStats($path) {
    $folders = 0;
    $files = 0;
    
    if (!is_dir($path)) {
        return ['folders' => 0, 'files' => 0];
    }
    
    $items = scandir($path);
    $items = array_diff($items, array('.', '..'));
    
    foreach ($items as $item) {
        $fullPath = $path . DIRECTORY_SEPARATOR . $item;
        if (is_dir($fullPath)) {
            $folders++;
            $subStats = getFolderStats($fullPath);
            $folders += $subStats['folders'];
            $files += $subStats['files'];
        } else {
            $files++;
        }
    }
    
    return ['folders' => $folders, 'files' => $files];
}

function getFileIcon($extension) {
    $icons = [
        'php' => '🐘',
        'html' => '🌐',
        'css' => '🎨',
        'js' => '📜',
        'json' => '📋',
        'txt' => '📄',
        'pdf' => '📕',
        'jpg' => '🖼️',
        'png' => '🖼️',
        'gif' => '🖼️',
        'zip' => '📦',
        'rar' => '📦',
        'mp3' => '🎵',
        'mp4' => '🎬',
        'doc' => '📘',
        'docx' => '📘',
        'xls' => '📗',
        'xlsx' => '📗'
    ];
    
    return isset($icons[strtolower($extension)]) ? $icons[strtolower($extension)] : '📄';
}
?>
