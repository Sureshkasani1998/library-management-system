<!DOCTYPE html>
<html>
<head>
    <title>AJAX Search</title>

    <script>
    function searchBooks()
    {
        let search =
        document.getElementById("search").value;

        let xhr = new XMLHttpRequest();

        xhr.onreadystatechange = function()
        {
            if(xhr.readyState == 4 && xhr.status == 200)
            {
                document.getElementById("result").innerHTML =
                xhr.responseText;
            }
        };

        xhr.open(
            "GET",
            "ajax_search.php?search=" + search,
            true
        );

        xhr.send();
    }
    </script>

</head>
<body>

<h2>Live Book Search</h2>

<input
type="text"
id="search"
onkeyup="searchBooks()"
placeholder="Search Book">

<br><br>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Book</th>
    <th>Author</th>
    <th>Category</th>
    <th>Quantity</th>
</tr>

<tbody id="result">

</tbody>

</table>

</body>
</html>