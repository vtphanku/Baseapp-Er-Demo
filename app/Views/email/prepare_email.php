<div class="container mt-5">
    <form method="POST" action="<?= site_url('SendMail/sendMailFromPost') ?>">
        <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
        <div class="form-group">
            <label>Receiver Email</label>
            <input type="text" name="mailTo" class="form-control">
        </div>

        <div class="form-group">
            <label>Your Subject</label>
            <input type="text" name="subject" class="form-control">
        </div>
        <div class="form-group">
            <label>Message</label>
            <textarea rows="6" type="text" id="message" name="message" class="form-control"></textarea>
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-primary btn-block">Submit</button>
        </div>
    </form>
</div>
