import { __ } from '@wordpress/i18n';
import {
	useBlockProps,
	InspectorControls,
	useSetting,
	ColorPaletteControl,
} from '@wordpress/block-editor';
import {
	PanelBody,
	RangeControl,
	ToggleControl,
	FontSizePicker,
	Disabled,
	__experimentalToolsPanel as ToolsPanel,
	__experimentalToolsPanelItem as ToolsPanelItem,
	__experimentalUnitControl as UnitControl,
	BorderControl,
} from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';

export default function Edit( { attributes, setAttributes } ) {
	const {
		columns,
		itemMinWidth,
		itemGap,
		groupByFormat,
		showOtherGroup,
		showToggleAll,
		showResetFilters,
		startCollapsed,
		itemBackground,
		itemTextColor,
		itemBorderColor,
		itemBorderWidth,
		itemBorderRadius,
		itemPadding,
		itemFontSize,
		headerBackground,
		headerTextColor,
		headerFontSize,
	} = attributes;
	const blockProps = useBlockProps();
	const colors = useSetting( 'color.palette' ) || [];
	const fontSizes = useSetting( 'typography.fontSizes' ) || [];

	const itemBorderValue = {
		color: itemBorderColor || undefined,
		width: itemBorderWidth || undefined,
	};

	const resetItemStyling = () => {
		setAttributes( {
			itemBackground: '',
			itemTextColor: '',
			itemBorderColor: '',
			itemBorderWidth: '0px',
			itemBorderRadius: '4px',
			itemPadding: '16px',
			itemFontSize: '',
		} );
	};

	const resetHeaderStyling = () => {
		setAttributes( {
			headerBackground: '',
			headerTextColor: '',
			headerFontSize: '',
		} );
	};

	return (
		<>
			<InspectorControls>
				<PanelBody
					title={ __( 'Layout', 'tti-resources' ) }
					initialOpen={ true }
				>
					<RangeControl
						label={ __( 'Columns', 'tti-resources' ) }
						help={ __(
							'0 = auto-fill based on minimum width.',
							'tti-resources'
						) }
						value={ columns }
						onChange={ ( val ) =>
							setAttributes( { columns: val } )
						}
						min={ 0 }
						max={ 6 }
					/>
					<UnitControl
						label={ __( 'Item minimum width', 'tti-resources' ) }
						value={ itemMinWidth }
						onChange={ ( val ) =>
							setAttributes( { itemMinWidth: val } )
						}
					/>
					<UnitControl
						label={ __( 'Grid gap', 'tti-resources' ) }
						value={ itemGap }
						onChange={ ( val ) =>
							setAttributes( { itemGap: val } )
						}
					/>
				</PanelBody>
				<PanelBody
					title={ __( 'Display', 'tti-resources' ) }
					initialOpen={ false }
				>
					<ToggleControl
						label={ __(
							'Group by format',
							'tti-resources'
						) }
						help={ groupByFormat
							? __( 'Resources grouped by format with collapsible headers.', 'tti-resources' )
							: __( 'All resources in a flat grid, no grouping.', 'tti-resources' )
						}
						checked={ groupByFormat }
						onChange={ ( val ) =>
							setAttributes( { groupByFormat: val } )
						}
					/>
					{ groupByFormat && (
						<ToggleControl
							label={ __(
								'Show "Other" group',
								'tti-resources'
							) }
							help={ __( 'Show unassigned resources under an "Other" heading.', 'tti-resources' ) }
							checked={ showOtherGroup }
							onChange={ ( val ) =>
								setAttributes( { showOtherGroup: val } )
							}
						/>
					) }
					<ToggleControl
						label={ __(
							'Show collapse all button',
							'tti-resources'
						) }
						checked={ showToggleAll }
						onChange={ ( val ) =>
							setAttributes( { showToggleAll: val } )
						}
					/>
					<ToggleControl
						label={ __(
							'Show reset filters button',
							'tti-resources'
						) }
						checked={ showResetFilters }
						onChange={ ( val ) =>
							setAttributes( { showResetFilters: val } )
						}
					/>
					<ToggleControl
						label={ __( 'Start collapsed', 'tti-resources' ) }
						checked={ startCollapsed }
						onChange={ ( val ) =>
							setAttributes( { startCollapsed: val } )
						}
					/>
				</PanelBody>
				<ToolsPanel
					label={ __( 'Item Styling', 'tti-resources' ) }
					resetAll={ resetItemStyling }
				>
					<ToolsPanelItem
						hasValue={ () => !! itemBackground }
						label={ __( 'Background', 'tti-resources' ) }
						onDeselect={ () =>
							setAttributes( { itemBackground: '' } )
						}
					>
						<ColorPaletteControl
							label={ __( 'Background', 'tti-resources' ) }
							value={ itemBackground }
							onChange={ ( val ) =>
								setAttributes( {
									itemBackground: val || '',
								} )
							}
						/>
					</ToolsPanelItem>
					<ToolsPanelItem
						hasValue={ () => !! itemTextColor }
						label={ __( 'Text color', 'tti-resources' ) }
						onDeselect={ () =>
							setAttributes( { itemTextColor: '' } )
						}
					>
						<ColorPaletteControl
							label={ __( 'Text color', 'tti-resources' ) }
							value={ itemTextColor }
							onChange={ ( val ) =>
								setAttributes( {
									itemTextColor: val || '',
								} )
							}
						/>
					</ToolsPanelItem>
					<ToolsPanelItem
						hasValue={ () =>
							!! itemBorderColor ||
							( !! itemBorderWidth &&
								itemBorderWidth !== '0px' )
						}
						label={ __( 'Border', 'tti-resources' ) }
						onDeselect={ () =>
							setAttributes( {
								itemBorderColor: '',
								itemBorderWidth: '0px',
							} )
						}
					>
						<BorderControl
							colors={ colors }
							label={ __( 'Border', 'tti-resources' ) }
							value={ itemBorderValue }
							onChange={ ( val ) =>
								setAttributes( {
									itemBorderColor: val?.color || '',
									itemBorderWidth: val?.width || '0px',
								} )
							}
							withSlider
						/>
					</ToolsPanelItem>
					<ToolsPanelItem
						hasValue={ () =>
							!! itemBorderRadius &&
							itemBorderRadius !== '4px'
						}
						label={ __( 'Border radius', 'tti-resources' ) }
						onDeselect={ () =>
							setAttributes( { itemBorderRadius: '4px' } )
						}
					>
						<UnitControl
							label={ __(
								'Border radius',
								'tti-resources'
							) }
							value={ itemBorderRadius }
							onChange={ ( val ) =>
								setAttributes( { itemBorderRadius: val } )
							}
						/>
					</ToolsPanelItem>
					<ToolsPanelItem
						hasValue={ () =>
							!! itemPadding && itemPadding !== '16px'
						}
						label={ __( 'Padding', 'tti-resources' ) }
						onDeselect={ () =>
							setAttributes( { itemPadding: '16px' } )
						}
					>
						<UnitControl
							label={ __( 'Padding', 'tti-resources' ) }
							value={ itemPadding }
							onChange={ ( val ) =>
								setAttributes( { itemPadding: val } )
							}
						/>
					</ToolsPanelItem>
					<ToolsPanelItem
						hasValue={ () => !! itemFontSize }
						label={ __( 'Font size', 'tti-resources' ) }
						onDeselect={ () =>
							setAttributes( { itemFontSize: '' } )
						}
					>
						<FontSizePicker
							fontSizes={ fontSizes }
							value={ itemFontSize }
							onChange={ ( val ) =>
								setAttributes( {
									itemFontSize: val || '',
								} )
							}
							withReset={ false }
						/>
					</ToolsPanelItem>
				</ToolsPanel>
				<ToolsPanel
					label={ __( 'Header Styling', 'tti-resources' ) }
					resetAll={ resetHeaderStyling }
				>
					<ToolsPanelItem
						hasValue={ () => !! headerBackground }
						label={ __( 'Background', 'tti-resources' ) }
						onDeselect={ () =>
							setAttributes( { headerBackground: '' } )
						}
					>
						<ColorPaletteControl
							label={ __( 'Background', 'tti-resources' ) }
							value={ headerBackground }
							onChange={ ( val ) =>
								setAttributes( {
									headerBackground: val || '',
								} )
							}
						/>
					</ToolsPanelItem>
					<ToolsPanelItem
						hasValue={ () => !! headerTextColor }
						label={ __( 'Text color', 'tti-resources' ) }
						onDeselect={ () =>
							setAttributes( { headerTextColor: '' } )
						}
					>
						<ColorPaletteControl
							label={ __( 'Text color', 'tti-resources' ) }
							value={ headerTextColor }
							onChange={ ( val ) =>
								setAttributes( {
									headerTextColor: val || '',
								} )
							}
						/>
					</ToolsPanelItem>
					<ToolsPanelItem
						hasValue={ () => !! headerFontSize }
						label={ __( 'Font size', 'tti-resources' ) }
						onDeselect={ () =>
							setAttributes( { headerFontSize: '' } )
						}
					>
						<FontSizePicker
							fontSizes={ fontSizes }
							value={ headerFontSize }
							onChange={ ( val ) =>
								setAttributes( {
									headerFontSize: val || '',
								} )
							}
							withReset={ false }
						/>
					</ToolsPanelItem>
				</ToolsPanel>
			</InspectorControls>
			<div { ...blockProps }>
				<Disabled>
					<ServerSideRender
						block="tti-resources/resource-list"
						attributes={ attributes }
					/>
				</Disabled>
			</div>
		</>
	);
}
