<?php
/**
 * Customizer repeater control (list of rows with text / textarea / select /
 * checkbox / image fields). The value is stored as a JSON string.
 *
 * @package monte-napoleone
 */

defined( 'ABSPATH' ) || exit;

class MN_Repeater_Control extends WP_Customize_Control {

	public $type = 'mn_repeater';

	/** @var array Field definitions. */
	public $fields = array();

	public function to_json() {
		parent::to_json();
		$this->json['fields'] = $this->fields;
	}

	public function render_content() {
		?>
		<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
		<?php if ( $this->description ) : ?>
			<span class="description customize-control-description"><?php echo wp_kses_post( $this->description ); ?></span>
		<?php endif; ?>
		<input type="hidden" class="mn-rep-value" <?php $this->link(); ?> value="<?php echo esc_attr( $this->value() ); ?>">
		<div class="mn-rep-rows"></div>
		<button type="button" class="button mn-rep-add">+ Add item</button>
		<?php
	}
}
