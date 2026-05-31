<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Models\Customer;
use App\Models\Order;

Route::get('/', function () {
    return view('menu');
});

/*
|--------------------------------------------------------------------------
| CLIENTES
|--------------------------------------------------------------------------
*/

Route::get('/clientes', function () {
    return Customer::all();
});

Route::get('/clientes-querybuilder', function () {
    return DB::table('customers')->get();
});

Route::get('/clientes-eloquent', function () {
    return Customer::all();
});

/*
|--------------------------------------------------------------------------
| 2. Clientes activos
|--------------------------------------------------------------------------
*/

Route::get('/activos-qb', function () {
    return DB::table('customers')
        ->where('status', 'active')
        ->get();
});

Route::get('/activos-eloquent', function () {
    return Customer::where('status', 'active')->get();
});

/*
|--------------------------------------------------------------------------
| 3. Buscar cliente por ID
|--------------------------------------------------------------------------
*/

Route::get('/cliente-qb', function () {
    return DB::table('customers')
        ->where('id', 1)
        ->first();
});

Route::get('/cliente-eloquent', function () {
    return Customer::find(1);
});

/*
|--------------------------------------------------------------------------
| 4. Últimos 5 clientes
|--------------------------------------------------------------------------
*/

Route::get('/ultimos-qb', function () {
    return DB::table('customers')
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get();
});

Route::get('/ultimos-eloquent', function () {
    return Customer::orderBy('created_at', 'desc')
        ->limit(5)
        ->get();
});

/*
|--------------------------------------------------------------------------
| 5. Contar clientes de México
|--------------------------------------------------------------------------
*/

Route::get('/conteo-qb', function () {
    return DB::table('customers')
        ->where('country', 'Mexico')
        ->count();
});

Route::get('/conteo-eloquent', function () {
    return Customer::where('country', 'Mexico')
        ->count();
});

/*
|--------------------------------------------------------------------------
| 6. Insertar Ana
|--------------------------------------------------------------------------
*/

Route::get('/insertar-ana-qb', function () {

    DB::table('customers')
        ->where('email', 'ana@email.com')
        ->delete();

    DB::table('customers')->insert([
        'name' => 'Ana',
        'email' => 'ana@email.com',
        'status' => 'active',
        'country' => 'Mexico',
        'created_at' => now(),
        'updated_at' => now()
    ]);

    return 'Ana insertada correctamente';
});

Route::get('/insertar-ana-eloquent', function () {

    Customer::updateOrCreate(
        ['email' => 'ana@email.com'],
        [
            'name' => 'Ana',
            'status' => 'active',
            'country' => 'Mexico'
        ]
    );

    return 'Ana procesada correctamente';
});

/*
|--------------------------------------------------------------------------
| 7. Actualizar cliente
|--------------------------------------------------------------------------
*/

Route::get('/actualizar-qb', function () {

    DB::table('customers')
        ->where('id', 3)
        ->update([
            'status' => 'premium'
        ]);

    return 'Cliente actualizado';
});

Route::get('/actualizar-eloquent', function () {

    $customer = Customer::find(3);

    if (!$customer) {
        return 'Cliente no encontrado';
    }

    $customer->update([
        'status' => 'premium'
    ]);

    return 'Cliente actualizado';
});

/*
|--------------------------------------------------------------------------
| 8. Eliminar cliente
|--------------------------------------------------------------------------
*/

Route::get('/eliminar-qb', function () {

    DB::table('customers')
        ->where('id', 5)
        ->delete();

    return 'Cliente eliminado';
});

Route::get('/eliminar-eloquent', function () {

    $customer = Customer::find(5);

    if (!$customer) {
        return 'Cliente no existe';
    }

    $customer->delete();

    return 'Cliente eliminado';
});

/*
|--------------------------------------------------------------------------
| Insertar pedidos de prueba
|--------------------------------------------------------------------------
*/

Route::get('/insertar-pedidos', function () {

    Order::truncate();

    Order::create([
        'customer_id' => 1,
        'total' => 700,
        'status' => 'paid'
    ]);

    Order::create([
        'customer_id' => 1,
        'total' => 200,
        'status' => 'pending'
    ]);

    Order::create([
        'customer_id' => 2,
        'total' => 900,
        'status' => 'paid'
    ]);

    return 'Pedidos insertados correctamente';
});

/*
|--------------------------------------------------------------------------
| 9. Clientes con pedidos (JOIN)
|--------------------------------------------------------------------------
*/

Route::get('/clientes-pedidos-qb', function () {

    return DB::table('customers')
        ->join('orders', 'customers.id', '=', 'orders.customer_id')
        ->select(
            'customers.id',
            'customers.name',
            'orders.total',
            'orders.status'
        )
        ->get();
});

Route::get('/clientes-pedidos-eloquent', function () {

    return Customer::with('orders')->get();
});

/*
|--------------------------------------------------------------------------
| 10. Clientes con facturas > 500
|--------------------------------------------------------------------------
*/

Route::get('/clientes-facturas-qb', function () {

    return DB::table('customers')
        ->join('orders', 'customers.id', '=', 'orders.customer_id')
        ->where('orders.total', '>', 500)
        ->select(
            'customers.id',
            'customers.name',
            'orders.total'
        )
        ->get();
});

Route::get('/clientes-facturas-eloquent', function () {

    return Customer::whereHas('orders', function ($query) {

        $query->where('total', '>', 500);

    })->get();
});



/*
|--------------------------------------------------------------------------
| 3.3 INSPECCIÓN SQL (toSql y Query Log)
|--------------------------------------------------------------------------
*/

/*3.2 Transcripción y Ejecución: Elija al menos tres (3) consultas de lectura (SELECT) y
una (1) de modificación de datos (DML) de las planteadas en la matriz anterior.
Codifíquelas en su aplicación utilizando Query Builder y Eloquent ORM.*/




/* SELECT 1: TODOS LOS CLIENTES */

// Query Builder
Route::get('/p32-clientes-qb', function () {
    return DB::table('customers')->get();
});

// Eloquent
Route::get('/p32-clientes-e', function () {
    return Customer::all();
});


/* SELECT 2: CLIENTE POR ID */

// Query Builder
Route::get('/p32-cliente-qb', function () {
    return DB::table('customers')
        ->where('id', 1)
        ->first();
});

// Eloquent
Route::get('/p32-cliente-e', function () {
    return Customer::find(1);
});

/*SELECT 3: JOIN CLIENTES Y OEDIDOS*/

// Query Builder
Route::get('/p32-join-qb', function () {
    return DB::table('customers')
        ->join('orders', 'customers.id', '=', 'orders.customer_id')
        ->select(
            'customers.name',
            'orders.total',
            'orders.status'
        )
        ->get();
});

// Eloquent
Route::get('/p32-join-e', function () {
    return Customer::with('orders')->get();
});

/* DML UPDATE*/

// Query Builder
Route::get('/p32-update-qb', function () {

    DB::table('customers')
        ->where('id', 3)
        ->update([
            'status' => 'premium'
        ]);

    return 'Cliente actualizado usando Query Builder';
});

// Eloquent
Route::get('/p32-update-e', function () {

    $customer = Customer::find(3);

    if (!$customer) {
        return 'Cliente no encontrado';
    }

    $customer->update([
        'status' => 'premium'
    ]);

    return 'Cliente actualizado usando Eloquent';
});


/*
|--------------------------------------------------------------------------
| 3.3 INSPECCIÓN SQL
|--------------------------------------------------------------------------
*/

Route::get('/sql-activos', function () {

    return DB::table('customers')
        ->where('status', 'active')
        ->toSql();

});

Route::get('/sql-cliente', function () {

    return DB::table('customers')
        ->where('id', 1)
        ->toSql();

});

Route::get('/sql-join', function () {

    return DB::table('customers')
        ->join(
            'orders',
            'customers.id',
            '=',
            'orders.customer_id'
        )
        ->select(
            'customers.name',
            'orders.total'
        )
        ->toSql();

});