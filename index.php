<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>To Do List</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="container">
    <h1>To Do List</h1>

    <form id="addForm">
      <input id="title" type="text" placeholder="What needs to be done?" required>
      <button type="submit">Add</button>
    </form>

    <ul id="todos"></ul>
  </main>

  <script src="script.js"></script>
</body>
</html>
