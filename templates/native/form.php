<form class="lab-form" method="post" action="<?= $escape($action) ?>" novalidate>
  <input type="hidden" name="csrf_token" value="<?= $escape($csrf) ?>">
  <input type="hidden" name="view" value="<?= $escape($engine) ?>">
  <?php if ($errors): ?><div class="lab-errors" role="alert"><strong>Server validation</strong><ul><?php foreach ($errors as $error): ?><li><?= $escape($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  <label for="title">Task name <span class="required">*</span></label>
  <input id="title" name="title" type="text" value="<?= $escape($values['title']) ?>" placeholder="What needs to get done?">
  <label for="due_date">Due date <span class="required">*</span></label>
  <input id="due_date" name="due_date" type="date" value="<?= $escape($values['due_date']) ?>">
  <label for="priority">Priority</label>
  <select id="priority" name="priority">
    <?php foreach (['low', 'medium', 'high'] as $priority): ?><option value="<?= $escape($priority) ?>" <?= $values['priority'] === $priority ? 'selected' : '' ?>><?= $escape(View::priorityLabel($priority)) ?></option><?php endforeach; ?>
  </select>
  <label for="category_id">Category</label><select id="category_id" name="category_id"><option value="">Uncategorized</option>
    <?php foreach ($categories as $category): ?><option value="<?= $escape($category['id']) ?>" <?= $values['category_id'] === (string)$category['id'] ? 'selected' : '' ?>><?= $escape($category['name']) ?></option><?php endforeach; ?>
  </select>
  <label for="description">Notes <span class="optional">optional</span></label>
  <textarea id="description" name="description" rows="4" placeholder="A little context…"><?= $escape($values['description']) ?></textarea>
  <button class="primary-button" type="submit"><?= $escape($submitLabel) ?> <span>↗</span></button>
</form>
