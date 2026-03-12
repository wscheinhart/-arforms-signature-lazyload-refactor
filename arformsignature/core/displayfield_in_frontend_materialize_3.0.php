<?php
global $wpdb, $armainhelper, $arfieldhelper, $arformcontroller, $arrecordcontroller, $arfieldcontroller;
$form->form_css = ( $form->form_css );
$aweber_arr     = '';
$aweber_arr     = $form->form_css;
$newarr         = array();
if ( '' != $aweber_arr ) {
	$arr = maybe_unserialize( $aweber_arr );
	foreach ( $arr as $k => $v ) {
		$newarr[ $k ] = $v;
	}
}


$inline_css_with_style_tag = '';
$inline_css_without_style  = '';

if ( ARF_SIGNATURE_SLUG == $field['type'] ) {

	$return_string .= $arf_main_label;

	$return_string .= '<div class="controls">';

	if ( apply_filters( 'arf_check_for_draw_outside', false, $field ) ) {
		$return_string = apply_filters( 'arf_drawthisfieldfromoutside', $return_string, $field );
	} else {
		if ( ( isset( $field['enable_arf_prefix'] ) && 1 == $field['enable_arf_prefix'] ) || ( isset( $field['enable_arf_suffix'] ) && 1 == $field['enable_arf_suffix'] ) ) {

			$return_string .= ' <div class="arf_prefix_suffix_wrapper">';

			if ( 1 == $field['enable_arf_prefix'] ) {
				$return_string .= '<span id="arf_prefix_' . $field['field_key'] . '" class="arf_prefix" onclick=arfFocusInputField("' . $field['field_key'] . '");><i class="fa ' . $field['arf_prefix_icon'] . '"></i></span>';
			}
		}

		$border_color            = ( '' == $newarr['border_color'] ) ? '#000000' : $newarr['border_color'];
		$field_border_width      = ( '' == $newarr['arffieldborderwidthsetting'] ) ? '0' : $newarr['arffieldborderwidthsetting'];
		$field_border_style      = $newarr['arffieldborderstylesetting'];
		$border_radius           = ( '' == $newarr['border_radius'] ) ? '0px' : $newarr['border_radius'] . 'px';
		$arferrorstylecolor      = isset( $newarr['arferrorstylecolor'] ) ? $newarr['arferrorstylecolor'] : '';
		$arferrorstylecolor1     = explode( '|', $newarr['arferrorstylecolor'] );
		$arferrorstylecolor      = isset( $arferrorstylecolor1[0] ) ? $arferrorstylecolor1[0] : '';
		$arferrorstylecolorfont  = isset( $arferrorstylecolor1[1] ) ? $arferrorstylecolor1[1] : '';
		$arfvalidationerrorstyle = $newarr['arferrorstyle'];

		if ( 'normal' == $arfvalidationerrorstyle ) {
			$arferrorstylecolor2 = explode( '|', $newarr['arferrorstylecolor2'] );
			$arferrorstylecolor  = isset( $arferrorstylecolor2[2] ) ? $arferrorstylecolor2[2] : '';
		}

		$error_font_size    = $newarr['arffontsizesetting'] . 'px';
		$newerror_font      = $newarr['error_font'];
		$border_color_error = $newarr['arferrorbordercolorsetting'];
		$bg_color_error     = $newarr['arferrorbgcolorsetting'];

		$return_string .= '<div class="arf_dig_sig_pad arf_smoothed_' . $field['id'] . '_' . $arf_data_uniq_id . '" id="arf_smoothed_' . $field['id'] . '_' . $arf_data_uniq_id . '" >';

		$return_string .= '<div class="arf_dig_sig_sign arf_dig_sig_sigWrapper arf_dig_sig_field_' . $field['id'] . '_' . $arf_data_uniq_id . '" id="' . $field['id'] . '_' . $arf_data_uniq_id . '">';

		$arf_canvas_resize_cls = '';
		if ( wp_is_mobile() ) {
			$arf_canvas_resize_cls = ' arf_do_canvas_resize ';
		}

		$return_string .= '<canvas data-bgcolor="' . $newarr['bg_color'] . '" data-pencolor="' . $newarr['text_color'] . '" class="arf_dig_sig_pad ' . $arf_canvas_resize_cls . '" id="arf_canvas_' . $field['id'] . '_' . $arf_data_uniq_id . '" width="' . ( ( $field['image_width'] - $field_border_width ) - $field_border_width ) . '" height="' . $field['image_height'] . '" data-id="' . $field['field_key'] . '_' . $arf_data_uniq_id . '"></canvas>';

		$return_string .= '</div>';

		$return_string .= '<div class="arf_dig_sig_clear" data-id="' . $field['id'] . '_' . $arf_data_uniq_id . '">';

		$return_string .= '<img class="arf_clear_pad" data-title="' . esc_html__( 'Clear', 'ARForms-Digital-Signature' ) . '"  src="' . ARF_DIG_SIG_URL . '/images/clear-icon.png" />';

		$return_string .= '</div>';

		$return_string .= '<input data-id="' . $field['id'] . '" class="arf_signature_output arf_signature_output_input arf_signature_output_' . $field['id'] . '" type="text" id="field_' . $field['field_key'] . '_' . $arf_data_uniq_id . '" name="' . $field_name . '" ';

		if ( isset( $field['required'] ) && $field['required'] ) {
			$return_string .= 'data-validation-required-message="' . esc_attr( $field['blank'] ) . '" ';
		}

		if ( ( isset( $field['clear_on_focus'] ) && $field['clear_on_focus'] && ( isset( $field['default_value'] ) && ! empty( $field['default_value'] ) ) ) ) {
			if ( 1 == $field['default_blank'] ) {
				$return_string .= 'value="' . esc_attr( $field['value'] ) . '" ';
			} else {
				$return_string .= 'value="" ';
			}
		} else {
			if ( isset( $field['default_blank'] ) && 1 == $field['default_blank'] ) {
				$field_value    = isset( $field['value'] ) ? esc_attr( $field['value'] ) : '';
				$return_string .= ' value="' . $field_value . '" ';
			} else {
				$field_value    = isset( $field['value'] ) ? esc_attr( $field['value'] ) : '';
				$return_string .= ' placeholder="' . $field_value . '" ';
			}
		}

		$return_string .= $arfieldcontroller->input_fieldhtml( $field, false );

		$return_string .= $arfieldcontroller->input_html( $field, false );

		$return_string .= $arfieldhelper->arf_field_on_change_function( $field['id'], $arf_data_uniq_id, $form->options, $field['type'] );

		$return_string .= ' />';

		if ( isset( $field['description'] ) && ! empty( $field['description'] ) ) {
			$return_string .= '<div class="arf_field_description">' . esc_attr( $field['description'] ) . '</div>';
		}

		$return_string .= '</div>';

		if ( ( isset( $field['enable_arf_prefix'] ) && 1 == $field['enable_arf_prefix'] ) || ( isset( $field['enable_arf_suffix'] ) && 1 == $field['enable_arf_suffix'] ) ) {

			if ( 1 == $field['enable_arf_suffix'] ) {

				$return_string .= '<span id="arf_suffix_' . $field['field_key'] . '" class="arf_suffix" onclick=arfFocusInputField("' . $field['field_key'] . '");><i class="fa ' . $field['arf_suffix_icon'] . '"></i></span>';
			}

			$return_string .= '</div>';
		}

		$return_string       .= '</div>';
		$newarr['bg_color']   = ( isset( $newarr['bg_color'] ) && ! empty( $newarr['bg_color'] ) ) ? $newarr['bg_color'] : '#fff';
		$newarr['text_color'] = ( isset( $newarr['text_color'] ) && ! empty( $newarr['text_color'] ) ) ? $newarr['text_color'] : '#000000';
	}
}
