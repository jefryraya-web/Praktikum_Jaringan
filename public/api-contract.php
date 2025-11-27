<!DOCTYPE html>
<html>
<head>
    <title>API Contract</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 2rem;
            max-width: 100%; 
            overflow-x: hidden; }
        h2 {
            font-size: 2rem;
            margin-bottom: 1rem; }
        .wrap {
            width: 100%;
            max-width: 100%;  
            margin: 0 auto;}
        table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #d0d0d0;
            font-size: 1rem; }
        th, td {
            padding: 0.8rem;
            border: 1px solid #e0e0e0;}
        th {
            background: #e3e3e3;
            text-align: center; }
    </style>
</head>
<body>
<h2>API Contract</h2>
<div class="wrap">
    <table><tr>
            <th>Endpoint</th>
            <th>Method</th>
            <th>Autentikasi</th>
            <th>Parameter / Body</th>
            <th>Response (200)</th>
        </tr> <tr>
            <td>/api/v1/users</td>
            <td>GET</td>
            <td>Bearer</td>
            <td>page, per_page</td>
            <td>{ data:[...], meta:{...} }</td>
        </tr> <tr>
            <td>/api/v1/users/{id}</td>
            <td>GET</td>
            <td>Bearer</td>
            <td>path: id</td>
            <td>{ id, name, email, role, ... }</td>
        </tr><tr>
            <td>/api/v1/users</td>
            <td>POST</td>
            <td>Bearer (admin)</td>
            <td>name, email, password, role</td>
            <td>201 Created</td>
        </tr> <tr>
            <td>/api/v1/auth/login</td>
            <td>POST</td>
            <td>-</td>
            <td>email, password</td>
            <td>{ token }</td>
        </tr>
    </table>
</div>
</body>
</html>
