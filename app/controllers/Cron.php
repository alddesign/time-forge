<?php
declare(strict_types = 1);
namespace Alddesign\EzMvc\App\Controllers;

use Alddesign\EzMvc\App\CronRunner;
use Alddesign\EzMvc\App\Job;
use Alddesign\EzMvc\App\Orm\OrmClassGenertor;
use Alddesign\EzMvc\System\Controller;
use Alddesign\EzMvc\System\View;

abstract class Cron extends Controller
{
    
    public static function u()
    {
        /** @var Job */
        $job = Job::ormNew([5]);
        /** @var Job */
        $job2 = Job::ormNew([5]);
        $job2->updateExecNext();

        return;
    }

    public static function start()
    {
        if(!in_array($_SERVER['REMOTE_ADDR'] ?? '', ALLOW_START_FROM, true))
        {
            return;
        }

        CronRunner::start();
    }

    public static function dashboard()
    {
        $data = 
        [
            'title' => 'Dashboard'
        ];
        View::createRoot('Dashboard', $data)->render();
    }

    public static function jobs()
    {
        #$cg = OrmClassGenertor::createPdoMySql('localhost', 'time-forge', 'root', '');
        #$cg->generateClasses(['jobs'], dirname(__DIR__), 'Alddesign\EzMvc\App');

        $data = 
        [
            'title' => 'CRON Jobs',
            'jobs' => Job::ormMultipleNew([['id', '>' , 0]])
        ];
        View::createRoot('Jobs', $data)->render();
    }


    public static function new()
    {
        $data = 
        [
            'title' => 'New CRON Job',
            'id' => 0,
            'job' => new Job()
        ];
        View::createRoot('NewEdit', $data)->render();
    }

    public static function edit($id)
    {
        /** @var Job $job */
        $job = Job::ormNew([intval($id)]);
        if(!$job)
        {
            return;
        }

        $data = 
        [
            'title' => sprintf('Edit "%s"', $job->name),
            'id' => $job->id,
            'job' => $job
        ];
        View::createRoot('NewEdit', $data)->render();
    }
}