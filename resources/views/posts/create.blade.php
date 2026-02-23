<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
</head>
<body>
    <h1>Create new post</h1>
    <form action="/posts" method="post">
        <div>
            <label for="title">Title:</label><br>
            <input type="text" id="title" name="title"><br>
        </div>
        <div>
             <label for="content">Content:</label><br>
            <textarea name ="content" id="content"></textarea><br><br>
        </div>
        <div>
            <input type="submit" value="Submit">
        </div>
    </form> 
</body>
</html>