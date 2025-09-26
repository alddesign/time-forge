<?php 
namespace Alddesign\EzMvc\App;
use Alddesign\EzMvc\System\View;

/** @var Job $job */
?>

<?php View::createChild('html-head', $this)->render(); ?> 

<form action="<?= hu('Api/newUpdate') ?>" method="post">
    <input type="hidden" name="id" value="<?= intval($id ?? 0) ?>">
    <!-- General -->
    <fieldset>
        <legend>General</legend>
        <div class="grid">
            <div class="s12 m4 l4">
                <div class="field border label">
                    <input name="name" type="text" value="<?= h($job->name) ?>">
                    <label>Name</label>
                </div>
            </div>
            <div class="s12 m8 l8">
                <div class="field border label">
                    <input name="url" type="url" value="<?= h($job->url) ?>">
                    <label>URL</label>
                </div>
            </div>
        </div>
    </fieldset>

    <!-- Schedule -->
    <fieldset>
        <legend>Schedule</legend>
        <nav class="wrap">
            <label class="radio">
                <input name="type" value="1" type="radio" 
                    data-show=".type-1" data-hide=".type" <?= $job->type <= 1 ? 'checked' : '' ?>>
                <span>Minutely</span>
            </label>
            <label class="radio">
                <input name="type" value="2" type="radio" 
                    data-show=".type-2" data-hide=".type" <?= $job->type === 2 ? 'checked' : '' ?>>
                <span>Hourly</span>
            </label>
            <label class="radio">
                <input name="type" value="3" type="radio" 
                    data-show=".type-3" data-hide=".type" <?= $job->type === 3 ? 'checked' : '' ?>>
                <span>Hourly at</span>
            </label>
            <label class="radio">
                <input name="type" value="4" type="radio" 
                    data-show=".type-4" data-hide=".type" <?= $job->type === 4 ? 'checked' : '' ?>>
                <span>Daily at</span>
            </label>
            <label class="radio">
                <input name="type" value="5" type="radio" 
                    data-show=".type-5" data-hide=".type" <?= $job->type === 5 ? 'checked' : '' ?>>
                <span>Weekly on</span>
            </label>
            <label class="radio">
                <input name="type" value="6" type="radio" 
                    data-show=".type-6" data-hide=".type" <?= $job->type === 6 ? 'checked' : '' ?>>
                <span>Monthly on</span>
            </label>
        </nav>

        <div class="row wrap">
            <div class="field border label type type-1">
                <input name="execIvMinutes" type="number" min="1" 
                    value="<?= h($job->execIvMinutes > 0 ? $job->execIvMinutes : '') ?>">
                <label>Every ... minutes</label>
            </div>

            <div class="field border label type type-2">
                <input name="execIvHours" type="number" min="1" 
                    value="<?= h($job->execIvHours > 0 ? $job->execIvHours : '') ?>">
                <label>Every ... hours</label>
            </div>

            <div class="field suffix border type type-6">
                <select name="execDayOfMonth">
                    <option value="" <?= $job->execDayOfMonth <= 0 ? 'checked' : '' ?>>Day of Month...</option>
                    <?php for($i = 1; $i <= 31; $i++): ?>
                        <option value="<?= $i ?>" <?= $i === $job->execDayOfMonth ? 'checked' : '' ?>>
                            <?= $i ?>.
                        </option>
                    <?php endfor; ?>
                </select>
                <i>arrow_drop_down</i>
            </div>

            <div class="field suffix border type type-5">
                <select name="execWeekday">
                    <option value="" <?= $job->execWeekday < 0 ? 'checked' : '' ?>>Weekday...</option>
                    <option value="1" <?= $job->execWeekday === 1 ? 'checked' : '' ?>>Mon</option>
                    <option value="2" <?= $job->execWeekday === 2 ? 'checked' : '' ?>>Tue</option>
                    <option value="3" <?= $job->execWeekday === 3 ? 'checked' : '' ?>>Wed</option>
                    <option value="4" <?= $job->execWeekday === 4 ? 'checked' : '' ?>>Thu</option>
                    <option value="5" <?= $job->execWeekday === 5 ? 'checked' : '' ?>>Fri</option>
                    <option value="6" <?= $job->execWeekday === 6 ? 'checked' : '' ?>>Sat</option>
                    <option value="0" <?= $job->execWeekday === 0 ? 'checked' : '' ?>>Sun</option>
                </select>
                <i>arrow_drop_down</i>
            </div>
            
            <div class="field border label type type-4 type-5 type-6">
                <input name="execHour" type="number" min="1" max="23" 
                    value="<?= h($job->execHour > 0 ? $job->execHour : '') ?>">
                <label>HH</label>
            </div>
            
            <span class="type type-4 type-5 type-6"> : </span>
            
            <div class="field border label type type-3 type-4 type-5 type-6">
                <input name="execMinute" type="number" min="1" max="59"
                    value="<?= h($job->execMinute > 0 ? $job->execMinute : '') ?>">
                <label>MM</label>
            </div>
        </div>
    </fieldset>

    <!-- Advanced -->
    <fieldset>
        <legend>Advanced</legend>

        <label class="checkbox">
            <input name="post" type="checkbox" 
                data-show=".post" data-hide=".post" <?= $job->post ? 'checked' : '' ?>>
            <span>POST Request</span>
        </label>

        <div class="field textarea label border max post">
            <?php $v = empty($job->postData) ? '' : json_encode($job->postData); ?>
            <textarea name="postData" style="font-family: 'Courier New', Courier, monospace;"><?= h($v) ?></textarea>
            <label>Post Data</label>
            <span class="helper">Provide POST data in JSON Format</span>
        </div>

        <div class="space"></div>

        <label class="checkbox">
            <input name="noti" type="checkbox" data-show=".notification" data-hide=".notification" <?= $job->noti ? 'checked' : '' ?>>
            <span>E-Mail Notification</span>
        </label>

        <div class="grid notification">
            <div class="s12 m12 l12">
                <div class="field border label">
                    <input name="notiEmail" type="text" value="<?= h($job->notiEmail) ?>">
                    <label>E-Mail Address</label>
                    <span class="helper">The recipient of the notification</span>
                </div>
            </div>
            <div class="s12 m6 l3">
                <div class="field suffix border">
                    <select name="notiRespType">
                        <option value="0" <?= $job->notiRespType === 0 ? 'checked' : '' ?>>All</option>
                        <option value="1" <?= $job->notiRespType === 1 ? 'checked' : '' ?>>Error</option>
                        <option value="2" <?= $job->notiRespType === 2 ? 'checked' : '' ?>>Success</option>
                    </select>
                    <i>arrow_drop_down</i>
                    <span class="helper">Response Type</span>
                </div>
            </div>
            <div class="s12 m6 l3">
                <div class="field suffix border">
                    <select name="notiFilterType">
                        <option value="0" <?= $job->notiFilterType === 0 ? 'checked' : '' ?>>No text filter</option>
                        <option value="1" <?= $job->notiFilterType === 1 ? 'checked' : '' ?>>Response text contains</option>
                        <option value="2" <?= $job->notiFilterType === 2 ? 'checked' : '' ?>>Response text not contains</option>
                    </select>
                    <i>arrow_drop_down</i>
                    <span class="helper">Response filter</span>
                </div>
            </div>
            <div class="s12 m12 l6">
                <div class="field border label fg1">
                    <input name="notiFilter" type="text" value="<?= h($job->notiFilter) ?>">
                    <label>Response filter text</label>
                </div>
            </div>
        </div>
    </fieldset>

    <div class="medium-space"></div>
    <?php if($job->id > 0): ?>
        <button class="large" type="submit">
            <i>save</i>
            <span>Update CRON Job</span>
        </button>
    <?php else: ?>
        <button class="large" type="submit">
            <i>more_time</i>
            <span>Create CRON Job</span>
        </button>
    <?php endif; ?>
</form>

<?php View::createChild('html-foot', $this)->render(); ?> 