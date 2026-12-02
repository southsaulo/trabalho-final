<?php $flash = consumirFlash(); ?>
<?php if ($flash): ?>
<style>
    .aviso {
        margin-bottom: 16px;
        padding: 12px 16px;
        border-radius: 8px;
        font-weight: 600;
    }

    .aviso-ok {
        background: #dcfce7;
        color: #166534;
    }

    .aviso-erro {
        background: #fee2e2;
        color: #991b1b;
    }
</style>
<p class="aviso <?= $flash['tipo'] === 'erro' ? 'aviso-erro' : 'aviso-ok' ?>"><?= e($flash['texto']) ?></p>
<?php endif; ?>
