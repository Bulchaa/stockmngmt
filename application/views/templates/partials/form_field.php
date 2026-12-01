<?php
/**
 * Form field (PARTIAL) — label + control + help text + validation error.
 *
 *   <?php $this->load->view('templates/partials/form_field', array(
 *       'ff' => array(
 *           'label'       => 'Brand name',
 *           'name'        => 'brand_name',
 *           'type'        => 'text',          // text|password|email|tel|number|date|textarea|select|file|hidden
 *           'required'    => TRUE,
 *           'placeholder' => 'Enter brand name',
 *           'value'       => '',
 *           'help'        => 'Shown on receipts.',
 *           'error'       => form_error('brand_name'),
 *           'options'     => array('1' => 'Active', '2' => 'Inactive'), // for select
 *           'selected'    => '1',
 *           'col'         => 'md:col-span-6', // optional grid class on the wrapper
 *           'class'       => '',               // extra classes for the control
 *           'attr'        => 'autocomplete="off"',
 *       ),
 *   )); ?>
 *
 * Supports: text, password, email, tel, number, date, datetime-local, textarea,
 * select, file, hidden. `error` may come from form_error() or a JS-injected span.
 *
 * @var array $ff Field configuration (required)
 */

$ff = array_merge(array(
    'label'       => '',
    'name'        => '',
    'id'          => '',
    'type'        => 'text',
    'value'       => '',
    'placeholder' => '',
    'required'    => FALSE,
    'help'        => '',
    'error'       => '',
    'options'     => array(),
    'selected'    => NULL,
    'col'         => '',
    'class'       => '',
    'attr'        => '',
    'rows'        => 4,
    'autocomplete'=> '',
), isset($ff) && is_array($ff) ? $ff : array());

if ($ff['id'] === '') {
    $ff['id'] = $ff['name'];
}

$has_error  = ($ff['error'] !== '' && $ff['error'] !== NULL);
$control_cls = 'form-control ' . $ff['class'];
$required    = $ff['required'] ? ' required' : '';
$auto        = $ff['autocomplete'] !== '' ? ' autocomplete="' . html_escape($ff['autocomplete']) . '"' : '';

// Hidden fields render on their own.
if ($ff['type'] === 'hidden') {
    echo '<input type="hidden" name="' . html_escape($ff['name']) . '" id="' . html_escape($ff['id']) . '" value="' . html_escape((string) $ff['value']) . '"' . $ff['attr'] . '>';
    return;
}

$wrapper_class = 'form-group' . ($ff['col'] !== '' ? ' ' . $ff['col'] : '') . ($has_error ? ' has-error' : '');
?>
<div class="<?php echo $wrapper_class; ?>">
  <?php if ($ff['label'] !== ''): ?>
    <label for="<?php echo html_escape($ff['id']); ?>">
      <?php echo html_escape($ff['label']); ?>
      <?php if ($ff['required']): ?><span class="text-rose-500">*</span><?php endif; ?>
    </label>
  <?php endif; ?>

  <?php if ($ff['type'] === 'textarea'): ?>
    <textarea class="<?php echo trim($control_cls); ?>"
              id="<?php echo html_escape($ff['id']); ?>"
              name="<?php echo html_escape($ff['name']); ?>"
              rows="<?php echo (int) $ff['rows']; ?>"
              placeholder="<?php echo html_escape($ff['placeholder']); ?>"
              <?php echo $required . $auto . $ff['attr']; ?>><?php echo html_escape((string) $ff['value']); ?></textarea>

  <?php elseif ($ff['type'] === 'select'): ?>
    <select class="<?php echo trim($control_cls); ?>"
            id="<?php echo html_escape($ff['id']); ?>"
            name="<?php echo html_escape($ff['name']); ?>"
            <?php echo $required . $ff['attr']; ?>>
      <?php foreach ((array) $ff['options'] as $opt_value => $opt_label): ?>
        <option value="<?php echo html_escape((string) $opt_value); ?>"<?php echo ((string) $ff['selected'] === (string) $opt_value) ? ' selected' : ''; ?>>
          <?php echo html_escape((string) $opt_label); ?>
        </option>
      <?php endforeach; ?>
    </select>

  <?php else: ?>
    <input type="<?php echo html_escape($ff['type']); ?>"
           class="<?php echo trim($control_cls); ?>"
           id="<?php echo html_escape($ff['id']); ?>"
           name="<?php echo html_escape($ff['name']); ?>"
           value="<?php echo html_escape((string) $ff['value']); ?>"
           placeholder="<?php echo html_escape($ff['placeholder']); ?>"
           <?php echo $required . $auto . $ff['attr']; ?>>
  <?php endif; ?>

  <?php if ($ff['help'] !== ''): ?>
    <p class="help-block"><?php echo html_escape($ff['help']); ?></p>
  <?php endif; ?>

  <?php if ($has_error): ?>
    <p class="text-danger"><?php echo $ff['error']; ?></p>
  <?php endif; ?>
</div>
