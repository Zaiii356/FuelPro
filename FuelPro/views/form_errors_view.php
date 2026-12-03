<?php if (!empty($errors)): ?>
    <div class="alert alert-danger" role="alert">
        <strong>Please correct these details:</strong>
        <ul class="mb-0 mt-2">
            <?php foreach ($errors as $messages): ?>
                <?php foreach ($messages as $message): ?>
                    <li><?= e($message) ?></li>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
