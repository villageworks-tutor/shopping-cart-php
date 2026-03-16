	<nav>
		<a href="<?= $base ?>/items/search" style="margin-right: 5px">全商品</a>
		<?php if ($categories): ?>
			<?php foreach ($categories as $category): ?>
				<a href="<?= $base ?>/items/search?categoryCode=<?= $category->getCodeAsString() ?>"
					 style="margin-right: 5px"><?= $category->getName() ?></a>
			<?php endforeach; ?>
		<?php endif; ?>
		<a href="<?= $base ?>/cart" style="padding-left: 10px;">カートを見る</a>
	</nav>
