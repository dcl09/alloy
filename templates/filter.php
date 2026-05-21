<?php
function output_filter(array $filter_items)
{
?>
    <section class="filter-section shadow" aria-label="Filter classes">
        <div class="filter-grid">
            <?php foreach ($filter_items as $filter) {
                output_filter_item($filter['label'], $filter['name'], $filter['options']);
            } ?>

            <div class="filter-action">
                <button class="btn btn-ghost btn-lg" type="button">Clear Filters</button>
            </div>
        </div>
    </section>
<?php
}

function output_filter_item(string $label, string $name, array $options)
{
    $id = "filter-" . $name;
?>
    <div class="form-group">
        <label class="form-label" for="<?= htmlspecialchars($id) ?>"><?= htmlspecialchars($label) ?></label>
        <select id="<?= htmlspecialchars($id) ?>" name="<?= htmlspecialchars($name) ?>" class="input-base w-full">
            <?php foreach ($options as $option) {
                output_option($option);
            } ?>
        </select>
    </div>
<?php
}

function output_option(string $option)
{
?>
    <option value="<?= htmlspecialchars($option) ?>"><?= htmlspecialchars($option) ?></option>
<?php
}
