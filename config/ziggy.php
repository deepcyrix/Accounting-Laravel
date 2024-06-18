<?php

return [
  'except' => [
    '_debugbar.*', '_testing.*', '_ignition.*', 'horizon.*',
    'jobs.*', 'docs.*', 'api.*',
    'log-viewer.*'
  ],

  'groups' => [
    'core' => ['core.*'],
    'deep' => ['deep.*'],
    'portal' => [
      'portal.*', 'account.*',
      'core.conversion-rates.table',
      'core.customers.batchDelete',
      'core.customers.store',
      'core.customers.update',
      'core.addresses.book',
      'core.vendors.store',
      'core.vendors.update',
    ],
  ],
];