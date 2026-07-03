<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ── Bawaan CI4 (jangan dihapus) ──────────────────────────────
$routes->get('/', 'ChainController::index');

// ── Queue ─────────────────────────────────────────────────────
$routes->get('/queue',              'ChainController::queueForm');
$routes->post('/queue/enqueue',     'ChainController::enqueue');
$routes->post('/queue/commit',      'ChainController::commitBlock');

// ── Chain ─────────────────────────────────────────────────────
$routes->get('/chain',                   'ChainController::viewChain');
$routes->get('/chain/block/(:num)',      'ChainController::viewBlock/$1');

// ── Verifikasi ────────────────────────────────────────────────
$routes->get('/verify',             'ChainController::verify');
$routes->post('/verify/tamper',     'ChainController::tamper');
$routes->post('/chain/reset',       'ChainController::reset');

// ── Traceability ──────────────────────────────────────────────
$routes->get('/search',             'ChainController::search');