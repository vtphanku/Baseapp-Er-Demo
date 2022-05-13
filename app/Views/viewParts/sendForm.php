<div class="container-fluid">
    <div class="row">
        <div class="col-12">Form send example</div>
    </div>
    <form class="row" method="POST" action="<?= site_url('/SendEmail') ?>">
        <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
        <div class="col-12">
            <div class="row">
                <div class="col-12">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" id="name" name="name" class="form-control" value="">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <button type="submit">Submit</button>
                </div>
            </div>
        </div>
    </form>
</div>