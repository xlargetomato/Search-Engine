
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/all.min.css">
    <link rel="stylesheet" href="./src/input.css">
    <link rel="stylesheet" href="./src/output.css">
    <link rel="stylesheet" href="./css/style.css">
    <title>Add</title>
</head>
<body class="add-page">
<a href="/" class="bg-white text-black font-bold py-2 px-4 rounded-lg shadow-md hover:bg-gray-200 top-0 right-0 absolute" style="right: 10px;
    top: 10px;">Home</a>
<div class="flex space-y-4 input-database">
    <form id="form" style="display: flex;
    flex-direction: column;
    gap: 30px;">
    <div class="cont-inputs" style="gap: 60px;
    display: flex;
    justify-content: center;
    align-items: center;">
  <label for="input1" class="text-lg font-medium">Title</label>
  <input type="text" name="name" id="name" class="border border-gray-300 px-4 py-2 rounded-md focus:outline-none focus:border-blue-500">
  </div>
  <div class="cont-inputs">
  <label for="input2" class="text-lg font-medium" style="margin-right: 3px;
">Description</label>
  <input type="text" name="desc" id="desc" class="border border-gray-300 px-4 py-2 rounded-md focus:outline-none focus:border-blue-500">
</div>
<input class=" button-sus group rounded-lg p-6 bg-white ring-1 ring-slate-900/5 shadow-lg space-y-3 hover:bg-sky-500 hover:ring-sky-500" type="submit" name="submit" value="Submit">
    </form>
</div>
<script src="js/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function(){
        $('#form').submit(function(event){
            // Prevent the default form submission
            event.preventDefault();
            
            // Get form data
            var formData = $(this).serialize();
            
            // Send AJAX request
            $.ajax({
                type: 'POST',
                url: 'backend/add_data.php',
                data: formData,
                success: function(response){
                    // Handle the response
                    alert('Response from server: ' + response);
                    // You can do further processing here if needed
                },
                error: function(xhr, status, error){
                    alert('Error:', error);
                }
            });
        });
    });
</script>
</body>
</html>




