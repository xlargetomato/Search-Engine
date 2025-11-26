<?php
// Enable error reporting
error_reporting(E_ALL);

// Display errors on the screen
ini_set('display_errors', '1');

session_start();
include("settings.php");
include("sql.php");

function detectLanguage($input) {
    // Arabic Unicode range: \x{0600} to \x{06FF}
    // The regular expression checks for any Arabic characters in the string
    if (preg_match('/[\x{0600}-\x{06FF}]/u', $input)) {
        return 'Arabic';
    }
    return 'English';
}

function logError($message) {
    error_log("[PHP Error]: " . $message); // Log errors for debugging
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data_type = $_POST['data_type'] ?? null;
    $keyword = $_POST['keyword'] ?? null;
    $description = $_POST['description'] ?? null;
    $upload_dir = "../"; // Base upload directory

    // Determine the correct subdirectory
    $subdir = match ($data_type) {
        'video' => "videos/",
        'image' => "images/",
        'pdf' => "docs/",
        default => ""
    };

    $target_dir = $upload_dir . $subdir;

    if (!is_dir($target_dir)) {
        if (!mkdir($target_dir, 0755, true)) {
            error_log("Failed to create directory: " . $target_dir);
            echo "Error creating upload directory.";
        }
    }

    if (isset($_FILES['fileInput']) && $_FILES['fileInput']['name']) {
        

        $file = $_FILES['fileInput'];
        $filename = basename($file['name']);
        $fileextention = explode('.',$filename);
        $unique_filename = uniqid() . "." . $fileextention[array_key_last($fileextention)]; 
        $target_file = $target_dir . $unique_filename;

        $allowed_types = match ($data_type) {
            'video' => ["video/mp4", "video/avi"],
            'image' => ["image/jpeg", "image/png"],
            'pdf' => ["application/pdf", "application/x-pdf"],
            default => []
        };

        if (in_array($file['type'], $allowed_types)) {
            if($fileextention[array_key_last($fileextention)] == 'pdf'){
            $data_type = "doc";
            }
            if (move_uploaded_file($file['tmp_name'], $target_file)) {
                

                // Insert into the database
                if(detectLanguage($keyword) == 'Arabic'){
                $query = "INSERT INTO `dict` (`search_query_ar`, `file_url`, `content_type`) 
                          VALUES (?, ?, ?)";
                }else{
                $query = "INSERT INTO `dict` (`search_query_en`, `file_url`, `content_type`) 
                          VALUES (?, ?, ?)";
                }
                $stmt = $MM->prepare($query);
                if ($stmt) {
                    $target_file = join('/',array_slice(explode('/',$target_dir),1)) . $unique_filename;

                    $stmt->bind_param("sss", $keyword, $target_file, $data_type);
                    $stmt->execute();
                    if ($stmt->affected_rows > 0) {
                        echo "Data inserted into the database.";
                    } else {
                        logError("Error inserting data into the database: " . $stmt->error);
                        echo "Error inserting data into the database.";
                    }
                } else {
                    logError("Failed to prepare SQL query: " . $MM->error);
                    echo "Error with the SQL query.";
                }
            } else {
                logError("Failed to move uploaded file to: " . $target_file);
                echo "Error uploading file.";
            }
        } else {
            echo "Invalid file type.";
        }
    }
    // Handle text-based 'article'
    if ($data_type === 'article') {
            if(detectLanguage($keyword) == 'Arabic'){
            $query = "INSERT INTO `dict` (`search_query_ar`, `file_url`, `description`) VALUES (?, ?, ?)";
            }else{
            $query = "INSERT INTO `dict` (`search_query_en`, `file_url`, `description`) VALUES (?, ?, ?)";
            }
            $stmt = $MM->prepare($query);
            if ($stmt) {
                $stmt->bind_param("sss", $keyword, $text_file, $description);
                $stmt->execute();

                if ($stmt->affected_rows > 0) {
                    echo "data inserted into the database.";
                } else {
                    logError("Error inserting article text into the database: " . $stmt->error);
                    echo "Error inserting article text into the database.";
                }
            } else {
                logError("Failed to prepare SQL query for article: " . $MM->error);
                echo "Error with the SQL query.";
            }
    }

} else {
    echo "Invalid request method.";
}
