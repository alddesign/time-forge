<?php 
namespace Alddesign\EzMvc\App;
use Alddesign\EzMvc\System\Config;
use Alddesign\EzMvc\System\Helper;
use Alddesign\EzMvc\System\View;
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
        <title><?php echo EZ_APP_NAME ?></title>

        <link rel="icon" href="<?= Helper::url('assets/logo_192.png') ?>">
        <link rel="apple-touch-icon" href="<?= Helper::url('assets/logo_180.png') ?>"/>

        <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/beercss@3.12.8/dist/cdn/beer.min.css" rel="stylesheet">
        <link href="<?= Helper::url('assets/style.css') ?>" rel="stylesheet">

        <script type="module" src="https://cdn.jsdelivr.net/npm/beercss@3.12.8/dist/cdn/beer.min.js"></script>
        <script type="module" src="https://cdn.jsdelivr.net/npm/material-dynamic-colors@1.1.2/dist/cdn/material-dynamic-colors.min.js"></script>
        <script src="https://code.jquery.com/jquery-3.7.1.slim.min.js"></script>
        <script src="<?= Helper::url('assets/script.js') ?>"></script>

    </head>
    <body>
        <nav id="mainnav" class="left max m l">
            <header>
                <div id="logo" class="left-align">
                    <img src="<?= Helper::url('assets/logo_100.png') ?>">
                </div>
                <button id="nav-toggle" class="extra circle transparent"><i>menu_open</i></button>
                <a href="<?= hu('Cron/new') ?>" class="button">
                    <i>add</i> 
                    <span>New CRON Job </span>
                </a>
            </header>
            <a href="<?= Helper::url('Cron/dashboard') ?>">
                <i>dashboard</i>
                <div>Dashboard</div>
            </a>
            <a href="<?= Helper::url('Cron/jobs') ?>">
                <i>timer</i>
                <div>CRON Jobs</div>
            </a>
            <a href="<?= Helper::url('Cron/history') ?>">
                <i>history</i>
                <div>History</div>
            </a>
        </nav>

        <header class="responsive">
            <div class="row padding">

                <div class="max">
                    <div class="large-text no-margin"><?= EZ_APP_NAME ?></div>
                    <h3 class="no-margin"><?= h($title ?? $this->getRootView()->name) ?></h3>
                </div>
            </div>
        </header>

        <main class="responsive">
             