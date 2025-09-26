<?php
declare(strict_types = 1);
namespace Alddesign\EzMvc\App\Controllers;

use Alddesign\EzMvc\App\Job;
use Alddesign\EzMvc\System\Controller;
use Alddesign\EzMvc\System\Helper;

abstract class Api extends Controller
{
    public static function newUpdate()
    {
        $id = intval($_POST['id'] ?? 0);
        $job = new Job();
        if($id <= 0)
        {
            $job->dataFromPostRequest();
            $job->id = null;
            $job->updateExecNext();
            $job->ormSave();
        }
        else
        {
            $job->id = $id;
            $job->ormLoad();
            $job->dataFromPostRequest();
            $job->ormSave();
        }


        Helper::redirect('Cron/jobs');
    }

    public static function delete($id)
    {
        /** @var Job $job */
        $job = Job::ormNew([intval($id)]);
        if($job !== false)
        {
            $job->ormDelete();
        }
    }

}