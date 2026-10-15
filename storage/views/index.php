<?php view('layout.header'); ?>
<?php view('layout.navbar'); ?>

<div class="container py-5">
    <h1><?php echo  trans('keywords.welcome')  ?></h1>

    <button
        class="btn btn-primary"
        onclick="location.href='<?= url('dashboard') ?>'"
    >
        <?php echo  trans('keywords.dashboard')  ?>
    </button>

    <?php
        validate('email', 'test@test.com', ['email', 'required', 'string']);
        validate('required', 'test', ['required']);
        validate('numeric', '123', ['numeric']);
        validate('string', 'hello', ['string']);
        validate('boolean', 'true', ['boolean']);
    ?>

    <?php if (!empty(get_session('validations'))): ?>
        <div class="alert alert-danger mt-3">
            <ul>
                <?php foreach (get_session('validations') as $attribute => $message): ?>
                    <li><?php echo  $message  ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
</div>

<?php view('layout.footer'); ?>