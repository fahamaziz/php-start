<footer class="mt-auto border-t border-gray-200 bg-gray-50">
    <div class="mx-auto max-w-7xl px-4 py-6 text-center sm:px-6 lg:px-8">
        <?php if (!empty($heading)): ?>
            <p class="mb-2 text-lg font-semibold text-gray-900"><?= htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <p class="text-sm text-gray-600">&copy; <?= date('Y') ?> Your Website. All rights reserved.</p>
    </div>
</footer>
