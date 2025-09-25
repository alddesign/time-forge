<?php 
namespace Alddesign\EzMvc\App;
use Alddesign\EzMvc\System\View;

/** @var Job[] $jobs */
?>

<?php View::createChild('html-head', $this)->render(); ?> 

<form action="<?= hu('Api/new') ?>" method="post">
    <fieldset>
        <legend>General</legend>
        <div class="grid">
            <div class="s12 m4 l4">
                <div class="field border label">
                    <input name="name" type="text">
                    <label>Name</label>
                </div>
            </div>
            <div class="s12 m8 l8">
                <div class="field border label">
                    <input name="url" type="url">
                    <label>URL</label>
                </div>
            </div>
        </div>
    </fieldset>

    <fieldset>
        <legend>Schedule</legend>
        <nav class="wrap">
            <label class="radio">
                <input name="type" value="1" type="radio" checked>
                <span>Minutely</span>
            </label>
            <label class="radio">
                <input name="type" value="2" type="radio">
                <span>Hourly</span>
            </label>
            <label class="radio">
                <input name="type" value="3" type="radio">
                <span>Hourly at</span>
            </label>
            <label class="radio">
                <input name="type" value="4" type="radio">
                <span>Daily at</span>
            </label>
            <label class="radio">
                <input name="type" value="5" type="radio">
                <span>Weekly on</span>
            </label>
            <label class="radio">
                <input name="type" value="6" type="radio">
                <span>Monthly on</span>
            </label>
        </nav>

        <div class="row wrap">
            <div class="field border label show-type type-1" style="display: block;">
                <input name="minutes" type="number" min="1">
                <label>Every ... minutes</label>
            </div>

            <div class="field border label show-type type-2">
                <input name="hours" type="number" min="1">
                <label>Every ... hours</label>
            </div>

            <div class="field suffix border show-type type-6">
                <select name="dayOfMonth">
                    <option value="">Day of Month...</option>
                    <option value="1">1.</option>
                    <option value="2">2.</option>
                    <option value="3">3.</option>
                    <option value="4">4.</option>
                    <option value="5">5.</option>
                    <option value="6">6.</option>
                    <option value="7">7.</option>
                    <option value="8">8.</option>
                    <option value="9">9.</option>
                    <option value="10">10.</option>
                    <option value="11">11.</option>
                    <option value="12">12.</option>
                    <option value="13">13.</option>
                    <option value="14">14.</option>
                    <option value="15">15.</option>
                    <option value="16">16.</option>
                    <option value="17">17.</option>
                    <option value="18">18.</option>
                    <option value="19">19.</option>
                    <option value="20">20.</option>
                    <option value="21">21.</option>
                    <option value="22">22.</option>
                    <option value="23">23.</option>
                    <option value="24">24.</option>
                    <option value="25">25.</option>
                    <option value="26">26.</option>
                    <option value="27">27.</option>
                    <option value="28">28.</option>
                    <option value="29">29.</option>
                    <option value="30">30.</option>
                    <option value="31">31.</option>
                </select>
                <i>arrow_drop_down</i>
            </div>

            <div class="field suffix border show-type type-5">
                <select name="weekday">
                    <option value="">Weekday...</option>
                    <option value="1">Mon</option>
                    <option value="2">Tue</option>
                    <option value="3">Wed</option>
                    <option value="4">Thu</option>
                    <option value="5">Fri</option>
                    <option value="6">Sat</option>
                    <option value="0">Sun</option>
                </select>
                <i>arrow_drop_down</i>
            </div>
            
            <div class="field border label show-type type-4 type-5 type-6">
                <input name="hour" type="number" min="1" max="59">
                <label>HH</label>
            </div>
            
            <span class="show-type type-4 type-5 type-6"> : </span>
            
            <div class="field border label show-type type-3 type-4 type-5 type-6">
                <input name="minute" type="number" min="1" max="23">
                <label>MM</label>
            </div>
        </div>
    </fieldset>

    <fieldset>
        <legend>Advanced</legend>

        <label class="checkbox">
            <input name="post" type="checkbox" class="toggle" data-toggles=".post-data">
            <span>POST Request</span>
        </label>

        <div class="field textarea label border d-none post-data max">
            <textarea name="postData" style="font-family: 'Courier New', Courier, monospace;"></textarea>
            <label>Post Data</label>
            <span class="helper">Provide POST data in JSON Format</span>
        </div>

        <div class="space"></div>

        <label class="checkbox">
            <input name="not" type="checkbox" class="toggle" data-toggles=".notification">
            <span>E-Mail Notification</span>
        </label>

        <div class="grid d-none notification">
            <div class="s12 m12 l12">
                <div class="field border label d-none notification">
                    <input name="notEmail" type="text">
                    <label>E-Mail Address</label>
                    <span class="helper">The recipient of the notification</span>
                </div>
            </div>
            <div class="s12 m6 l3">
                <div class="field suffix border">
                    <select name="notResponse">
                        <option value="1">Every</option>
                        <option value="2">Error</option>
                        <option value="3">Success</option>
                    </select>
                    <i>arrow_drop_down</i>
                    <span class="helper">Response Type</span>
                </div>
            </div>
            <div class="s12 m6 l3">
                <div class="field suffix border">
                    <select name="notFilter">
                        <option value="0">No text filter</option>
                        <option value="1">Response text contains</option>
                        <option value="2">Response text not contains</option>
                    </select>
                    <i>arrow_drop_down</i>
                    <span class="helper">Response filter</span>
                </div>
            </div>
            <div class="s12 m12 l6">
                <div class="field border label fg1">
                    <input name="notFilterText" type="text">
                    <label>Response filter text</label>
                </div>
            </div>
        </div>
    </fieldset>

    <div class="medium-space"></div>
    <button class="extra" type="submit">
        <i>more_time</i>
        <span>Create CRON Job</span>
    </button>
</form>

<?php View::createChild('html-foot', $this)->render(); ?> 