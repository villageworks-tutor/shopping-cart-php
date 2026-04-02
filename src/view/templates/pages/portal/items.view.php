<main>
	<?php if ($items): ?>
	<?php if (!$isTop && count($items) > 0): ?>
		<p><?= count($items) ?>件の商品が見つかりました。</p>
	<?php endif; ?>
	<table>
		<tr>
			<th>NO</th>
			<th>商品名</th>
			<th>値段</th>
			<th></th>
		</tr>
		<?php foreach ($items as $item): ?>
		<tr>
			<td><?= $item->getId() ?></td>
			<td><?= $item->getName() ?></td>
			<td><?= $item->getPrice() ?>円</td>
			<td>
				<form action="cart/add" method="post">
					<input type="hidden" name="itemId" value="<?= $item->getId() ?>">
					<button>カートに追加</button>
				</form>
			</td>
		</tr>
		<?php endforeach; ?>
	</table>
	<?php else: ?>
		<p>指定された商品は見つかりませんでした。</p>
	<?php endif; ?>
</main>
