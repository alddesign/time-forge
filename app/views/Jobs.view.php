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
                <th>Exec Intval</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($jobs as $job): ?>
                <tr>
                    <td><?= h($job->name) ?></td>
                    <td><?= $job->getIntervalText() ?></td>
                    <td>
                        <button class="edit-job small-round" data-id="<?= $job->id ?>">
                            <i>edit</i>
                            <span>Edit</span>
                        </button>
                        <button class="delte-job square border error-border error-text" data-id="<?= $job->id ?>">
                            <i>delete</i>
                            <span>Delete</span>
                        </button>
                        <a class="button border square" href="<?= u('Cron/history/' . $job->id) ?>" target="_blank">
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