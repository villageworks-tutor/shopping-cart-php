	<nav>
		<form action="<?= $base ?>/items/search" method="get">
			<input type="text" name="name" placeholder="商品名"
				value="<?= $criteria === null ? "" : $criteria->getName() ?>" />
			<button style="width: 72px">検索</button>
		</form>
		<a href="<?= $base ?>/items/search" style="margin-right: 5px">全商品</a>
		<?php if ($categories): ?>
			<?php foreach ($categories as $category): ?>
				<?php if ($criteria !== null && $category->getCode() === $criteria->getCategoryAsInt()): ?>
					 <?= $category->getName() ?>
				<?php else: ?>
				<a href="<?= $base ?>/items/search?categoryCode=<?= $category->getCodeAsString() ?>"
					 style="margin-right: 5px">
					 <?= $category->getName() ?>
				</a>
				<?php endif; ?>
			<?php endforeach; ?>
		<?php endif; ?>
		<a href="<?= $base ?>/cart" style="padding-left: 10px;">カートを見る</a>
	</nav>
