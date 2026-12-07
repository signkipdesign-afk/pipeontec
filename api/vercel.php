<?php
/**
 * Vercel Serverless PHP Entrypoint
 */
chdir( dirname( __DIR__ ) );
require __DIR__ . '/../router.php';
