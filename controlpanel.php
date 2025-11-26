<?php include('backend/settings.php');
session_start();
if ($_SESSION['role'] != 'admin') { ?><script>
        window.location = '/';
    </script> <?php } ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/all.min.css">
    <link rel="stylesheet" href="./src/input.css">
    <link rel="stylesheet" href="./src/output.css">
    <link rel="stylesheet" href="./css/style.css">
    <title><?= $title ?></title>
</head>

<style>
    h1 {
        text-align: center;
        margin-top: 20px;
    }


    .sform {
        max-width: 600px;
        margin: 20px auto;
        padding: 20px;
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        min-width: 334px;
    }

    .slabel {
        display: block;
        margin-bottom: 10px;
    }

    .ainput[type="text"],
    .sinput[type="radio"],
    .button {
        margin-top: 5px;
        padding: 8px;
        font-size: 16px;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
    }

    .sinput[type="radio"] {
        margin-right: 10px;
    }

    .button {
        background-color: #007bff;
        color: #fff;
        border: none;
        cursor: pointer;
    }

    .button:hover {
        background-color: #0056b3;
    }

    .drop-zone {
        border: 2px dashed #ccc;
        border-radius: 4px;
        padding: 20px;
        text-align: center;
        margin-top: 10px;
        margin-bottom: 10px;
    }

    .drop-zone.highlight {
        border-color: #007bff;
    }

    .drop-zone input[type="file"] {
        display: none;
    }
</style>

<body class="font-sans bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-white">
    <?php include('parts/navbar.php'); ?>


    <h1>Control Panel</h1>
    <form class="sform" method="post" enctype="multipart/form-data">
        <label class="slabel">
            <input type="radio" name="data_type" value="video" class="sinput" required>
            Video
        </label>
        <label class="slabel">
            <input type="radio" name="data_type" value="pdf" class="sinput" required>
            PDF
        </label>
        <label class="slabel">
            <input type="radio" name="data_type" value="article" class="sinput" required>
            Article
        </label>
        <label class="slabel">
            <input type="radio" name="data_type" value="image" class="sinput" required>
            Image
        </label>
        <br>
        <div class="drop-zonee" id="dropZonee">
            <input type="file" name="fileInput" id="fileInput">
        </div>
        <div id="KeyWord">
            <label class="slabel">
                Keyword:
                <input type="text" name="keyword" class="ainput" required>
            </label>
            <label id="description" class="slabel">
                Description:
                <input type="text" name="description" class="ainput">
            </label>
            <br>
            <button type="submit" class="button">Submit</button>
        </div>
    </form>




    <div class="container-unique">
        <h1>Articles</h1>
        <div class="search-unique">
            <input type="text" id="searchInput-unique" placeholder="Search...">
        </div>
        <table id="articleTable-unique" class="a-table">
            <thead>
                <tr>
                    <th class="a-th">Keyword</th>
                    <th class="a-th">Type</th>
                    <th class="a-th">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php include('backend/get_data.php'); ?>
            </tbody>
        </table>
    </div>

    <div id="popupForm-unique" class="popupForm-unique">
        <form id="articleForm-unique" class="articleForm-unique">
            <h2>Add/Edit Article</h2>
            <input type="text" id="titleInput-unique" placeholder="Title" required>
            <input type="text" id="authorInput-unique" placeholder="Author" required>
            <textarea id="contentInput-unique" placeholder="Content" required></textarea>
            <button type="submit" id="saveBtn-unique">Save</button>
            <button type="button" id="cancelBtn-unique">Cancel</button>
        </form>
    </div>


    <hr style="width: 80%; margin: 30px auto;">



    <div class="comment-container">
        <h2 style="    margin-left: 10px;
">Pending Comments</h2>
<?php include('backend/get_comments.php'); ?>
    <div id="overlay-unique" class="overlay-unique"></div>
    <div id="editPopup-unique" class="editPopup-unique">
        <form id="editForm-unique" class="editForm-unique" style='text-align: start;'>
            <h2>Edit Article</h2>
            <input type="text" id="editTitleInput-unique" placeholder="Title" required>
            <textarea id="editDescriptionInput-unique" placeholder="Description"></textarea>
            <button type="submit" id="editBtn-unique">Save</button>
            <button type="button" id="cancelEditBtn-unique">Cancel</button>
        </form>
    </div>
    </div>

    <script src="js/scripts.js"></script>
    <script>
        $(document).ready(function() {
            $('#editForm-unique').on('submit', function(e) {
                e.preventDefault();
                });
            $('.sform').on('submit', function(e) {
                e.preventDefault(); // Prevent the default form submission
                const formData = new FormData(this);


                $.ajax({
                    url: 'backend/form_handler.php',
                    type: 'POST',
                    data: formData,
                    processData: false, // Needed for FormData
                    contentType: false, // Needed for FormData
                    success: function(response) {
                        alert("Response:" + response);
                        location.reload();
                    },
                    error: function(xhr, status, error) {
                        alert("AJAX error:" + status, error);
                        location.reload;
                    },
                });
            });

            $('#dropZonee').hide();
            $('#description').hide();
            $('#KeyWord').hide();
            // Script to manage radio button changes for dynamic display
            $('.sinput').on('change', function() {
                const value = $('[name="data_type"]:checked').val(); // Get the selected value
                console.log("Selected value:", value);

                if (value === 'article') { // For text-based articles
                    $('#dropZonee').hide(); // Hide file input
                    $('#KeyWord').show(); // Show keyword field
                    $('#description').show(); // Show description field
                } else { // For other file types
                    $('#dropZonee').show(); // Show file input
                    $('#KeyWord').show(); // Show keyword field
                    $('#description').hide(); // Hide description field
                }
            });
        });
    </script>
    <br>
    <div style="margin-top:auto;">
        <?php include("./parts/footer.php") ?>
    </div>
    <script src="js/scripts.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const searchInput = document.getElementById("searchInput-unique");
            const rows = document.querySelectorAll("#articleTable-unique tbody tr");

            searchInput.addEventListener("input", function() {
                const searchText = searchInput.value.trim().toLowerCase();

                rows.forEach(function(row) {
                    const title = row.querySelector(".a-td").textContent.toLowerCase();
                    if (title.includes(searchText)) {
                        row.style.display = "";
                    } else {
                        row.style.display = "none";
                    }
                });
            });
        });
        $(document).ready(function() {
            $('#cancelEditBtn-unique').on('click', function() {
                $('#editForm-unique').trigger("reset");
                $('#editPopup-unique').hide();
                $('#overlay-unique').hide();
            });
        });
    </script>
    <script>
        function approveComment(commentId) {
            $.ajax({
                url: 'backend/approve_comment.php',
                method: 'POST',
                data: { id: commentId },
                success: function() {
                    location.reload();
                },
                error: function() {
                    alert('Error approving comment.');
                }
            });
        }

        function rejectComment(commentId) {
            $.ajax({
                url: 'backend/reject_comment.php',
                method: 'POST',
                data: { id: commentId },
                success: function() {
                    location.reload();
                },
                error: function() {
                    alert('Error rejecting comment.');
                }
            });
        }
function editRecord(id) {
    const keyword = document.getElementById('editTitleInput-unique').value;
    const description = document.getElementById('editDescriptionInput-unique').value;

    $.ajax({
        url: 'backend/edit_backend.php',  // The backend endpoint for editing
        method: 'POST',
        data: { id: id, keyword: keyword, description: description },
        success: function (response) {
            const res = JSON.parse(response);
            if (res.status === 'success') {
                alert('Record updated successfully');
                location.reload();  // Reload the page or update the UI
            } else {
                alert(res.message);
            }
        },
        error: function () {
            alert('Error updating the record');
        }
        });
}

function deleteArticle(id) {
    if (!confirm('Are you sure you want to delete this?')) {
        return;
    }

    $.ajax({
        url: 'backend/delete_backend.php',  // The backend endpoint for deleting
        method: 'POST',
        data: { id: id },
        success: function (response) {
            const res = JSON.parse(response);
            if (res.status === 'success') {
                alert('Record deleted successfully');
                location.reload();  // Reload the page or update the UI
            } else {
                alert(res.message);
            }
        },
        error: function () {
            alert('Error deleting the record');
        }
    });
}

    </script>
</body>

</html>