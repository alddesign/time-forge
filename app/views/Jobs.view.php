<?php 
namespace Alddesign\EzMvc\App;
use Alddesign\EzMvc\System\View;

/** @var Job[] $jobs */
?>

<?php View::createChild('html-head', $this)->render(); ?> 

<?php if(empty($jobs)): ?>
    <p>No CRON jobs created yet...</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Execution Intval</th>
                <th>Next Exection</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($jobs as $job): ?>
                <tr>
                    <td><?= h($job->name) ?></td>
                    <td><?= h($job->getIntervalText()) ?></td>
                    <td><?= h($job->execNextLoc) ?></td>
                    <td>
                        <a class="button small-round" href="<?= u('Cron/edit/' . $job->id) ?>">
                            <i>edit</i>
                            <span>Edit</span>
                        </a>
                        <button class="delte-job square border error-border error-text" data-id="<?= $job->id ?>">
                            <i>delete</i>
                            <span>Delete</span>
                        </button>
                        <a class="button border square" href="<?= u('Cron/history/' . $job->id) ?>">
                            <i>history</i>
                            <span>History</span>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php View::createChild('html-foot', $this)->render(); ?> 