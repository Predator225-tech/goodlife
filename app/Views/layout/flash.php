<?php $successMessage = session()->getFlashdata('success'); ?>
<?php if (is_string($successMessage) && $successMessage !== ''): ?>
    <div class="alert alert-success\"><?= esc($successMessage) ?></div>
<?php endif; ?>

<?php $errorMessages = (array) (session()->getFlashdata('errors') ?? []); ?>
<?php if (! empty($errorMessages)): ?>
    <div class="alert alert-error">
        <?php foreach ($errorMessages as $error): ?>
            <div><?= esc((string) $error) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
