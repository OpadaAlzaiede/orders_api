<?php

/*
| Row counts for the large dataset seeders. The defaults give the week 1
| dataset; set smaller values in .env for a quick run, e.g. SEED_ORDERS=10000.
*/

return [
    'users' => (int) env('SEED_USERS', 100_000),
    'products' => (int) env('SEED_PRODUCTS', 10_000),
    'orders' => (int) env('SEED_ORDERS', 5_000_000),
];
