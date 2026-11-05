<?php

namespace Tests;

class MysqlTransactionalTestCase extends TestCase
{
    protected $connectionsToTransact = ['sqlite', 'mysql', 'mysql2'];
}
