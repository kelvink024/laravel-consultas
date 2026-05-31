<!DOCTYPE html>
<html>
<head>
    <title>Guía Laravel - Consultas</title>

    <style>

        body{
            font-family: Arial, sans-serif;
            background:#f5f5f5;
            padding:20px;
        }

        h1{
            text-align:center;
            color:#333;
        }

        .contenedor{
            width:900px;
            margin:auto;
        }

        h2{
            background:#0d6efd;
            color:white;
            padding:10px;
            border-radius:5px;
        }

        .btn{
            display:block;
            text-decoration:none;
            background:#198754;
            color:white;
            padding:10px;
            margin:5px 0;
            border-radius:5px;
        }

        .btn:hover{
            background:#146c43;
        }

        .grupo{
            background:white;
            padding:15px;
            margin-bottom:15px;
            border-radius:10px;
            box-shadow:0 0 5px rgba(0,0,0,0.1);
        }

    </style>

</head>
<body>

<div class="contenedor">

<h1>Guía de Trabajo Laravel - Consultas SQL, Query Builder y Eloquent ORM</h1>

<div class="grupo">
    <h2>Datos Generales</h2>

    <a class="btn" href="/clientes">Ver todos los clientes registrados</a>
    <a class="btn" href="/insertar-pedidos">Insertar pedidos de prueba</a>
</div>

<div class="grupo">
    <h2>1. Obtener todos los clientes de la base de datos</h2>

    <a class="btn" href="/clientes-querybuilder">Query Builder</a>
    <a class="btn" href="/clientes-eloquent">Eloquent ORM</a>
</div>

<div class="grupo">
    <h2>2. Filtrar clientes cuyo estado sea active</h2>

    <a class="btn" href="/activos-qb">Query Builder</a>
    <a class="btn" href="/activos-eloquent">Eloquent ORM</a>
</div>

<div class="grupo">
    <h2>3. Buscar un cliente específico mediante ID = 1</h2>

    <a class="btn" href="/cliente-qb">Query Builder</a>
    <a class="btn" href="/cliente-eloquent">Eloquent ORM</a>
</div>

<div class="grupo">
    <h2>4. Obtener los últimos 5 clientes creados</h2>

    <a class="btn" href="/ultimos-qb">Query Builder</a>
    <a class="btn" href="/ultimos-eloquent">Eloquent ORM</a>
</div>

<div class="grupo">
    <h2>5. Contar clientes cuyo país sea México</h2>

    <a class="btn" href="/conteo-qb">Query Builder</a>
    <a class="btn" href="/conteo-eloquent">Eloquent ORM</a>
</div>

<div class="grupo">
    <h2>6. Insertar un nuevo cliente llamado Ana</h2>

    <a class="btn" href="/insertar-ana-qb">Query Builder</a>
    <a class="btn" href="/insertar-ana-eloquent">Eloquent ORM</a>
</div>

<div class="grupo">
    <h2>7. Actualizar el estado a premium para el cliente ID = 3</h2>

    <a class="btn" href="/actualizar-qb">Query Builder</a>
    <a class="btn" href="/actualizar-eloquent">Eloquent ORM</a>
</div>

<div class="grupo">
    <h2>8. Eliminar definitivamente el cliente ID = 5</h2>

    <a class="btn" href="/eliminar-qb">Query Builder</a>
    <a class="btn" href="/eliminar-eloquent">Eloquent ORM</a>
</div>

<div class="grupo">
    <h2>9. Obtener clientes junto con sus pedidos (JOIN)</h2>

    <a class="btn" href="/clientes-pedidos-qb">Query Builder</a>
    <a class="btn" href="/clientes-pedidos-eloquent">Eloquent ORM</a>
</div>

<div class="grupo">
    <h2>10. Clientes con facturas o pedidos superiores a 500</h2>

    <a class="btn" href="/clientes-facturas-qb">Query Builder</a>
    <a class="btn" href="/clientes-facturas-eloquent">Eloquent ORM</a>
</div>

<div class="grupo">
    <h2>3.2 - SELECT 1: Obtener todos los clientes</h2>

    <a class="btn" href="/p32-clientes-qb">
        Query Builder
    </a>

    <a class="btn" href="/p32-clientes-e">
        Eloquent ORM
    </a>
</div>

<div class="grupo">
    <h2>3.2 - SELECT 2: Buscar cliente por ID = 1</h2>

    <a class="btn" href="/p32-cliente-qb">
        Query Builder
    </a>

    <a class="btn" href="/p32-cliente-e">
        Eloquent ORM
    </a>
</div>

<div class="grupo">
    <h2>3.2 - SELECT 3: JOIN Clientes y Pedidos</h2>

    <a class="btn" href="/p32-join-qb">
        Query Builder
    </a>

    <a class="btn" href="/p32-join-e">
        Eloquent ORM
    </a>
</div>

<div class="grupo">
    <h2>3.2 - DML: Actualizar Cliente ID = 3</h2>

    <a class="btn" href="/p32-update-qb">
        Query Builder
    </a>

    <a class="btn" href="/p32-update-e">
        Eloquent ORM
    </a>
</div>

<div class="grupo">
    <h2>3.3 - Inspección SQL (toSql)</h2>

    <a class="btn" href="/sql-activos">
        SQL Clientes Activos
    </a>

    <a class="btn" href="/sql-cliente">
        SQL Cliente por ID
    </a>

    <a class="btn" href="/sql-join">
        SQL JOIN Clientes y Pedidos
    </a>
</div>

</div>

</body>
</html>