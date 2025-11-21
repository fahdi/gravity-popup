/**
 * Gravity Forms Popup Admin JavaScript
 */

(function($) {
	'use strict';

	// Main plugin object
	const GFPopup = {
		// Configuration
		config: {
			ajaxUrl: gfpopupData.ajaxurl,
			nonce: gfpopupData.nonce,
			forms: gfpopupData.forms || {},
			strings: gfpopupData.strings || {},
		},

		// State
		state: {
			selectedFormId: null,
			isLoading: false,
		},

		/**
		 * Initialize the plugin
		 */
		init: function() {
			this.createModal();
			this.attachEvents();
			this.triggerHook('ready', this);
		},

		/**
		 * Create the modal HTML
		 */
		createModal: function() {
			const html = `
				<div class="gfpopup-modal" id="gfpopup-modal">
					<div class="gfpopup-modal-content">
						<div class="gfpopup-modal-header">
							<h2>${this.config.strings.previewForm || 'Select Form'}</h2>
							<button class="gfpopup-modal-close" id="gfpopup-modal-close">&times;</button>
						</div>
						<div class="gfpopup-modal-body">
							<h3>${this.config.strings.previewForm || 'Available Forms'}</h3>
							<ul class="gfpopup-form-list" id="gfpopup-form-list"></ul>
							<div id="gfpopup-form-preview" class="gfpopup-form-preview" style="display:none;"></div>
						</div>
						<div class="gfpopup-modal-footer">
							<button class="button" id="gfpopup-modal-cancel">${this.config.strings.cancel || 'Cancel'}</button>
							<button class="button button-primary" id="gfpopup-modal-insert" disabled>${this.config.strings.insertForm || 'Insert Form'}</button>
						</div>
					</div>
				</div>
			`;

			$('body').append(html);
		},

		/**
		 * Attach event listeners
		 */
		attachEvents: function() {
			const self = this;

			// Open modal buttons
			$(document).on('click', '#gfpopup-insert-form-btn, .gfpopup-insert-form-btn', function(e) {
				e.preventDefault();
				self.openModal();
			});

			// Load form buttons (created with gfpopup_button helper)
			$(document).on('click', '.gfpopup-load-form-btn', function(e) {
				e.preventDefault();
				const formId = $(this).data('form-id');
				if (formId) {
					self.selectForm(formId);
					self.openModal();
				}
			});

			// Close modal
			$(document).on('click', '#gfpopup-modal-close, #gfpopup-modal-cancel', function(e) {
				e.preventDefault();
				self.closeModal();
			});

			// Close modal on ESC key
			$(document).on('keydown', function(e) {
				if (e.key === 'Escape') {
					self.closeModal();
				}
			});

			// Form selection
			$(document).on('click', '.gfpopup-form-list li', function(e) {
				e.preventDefault();
				const formId = $(this).data('form-id');
				self.selectForm(formId);
			});

			// Preview form button
			$(document).on('click', '.gfpopup-preview-form', function(e) {
				e.preventDefault();
				const formId = $(this).data('form-id');
				self.previewForm(formId);
			});

			// Insert form button
			$(document).on('click', '#gfpopup-modal-insert', function(e) {
				e.preventDefault();
				self.insertForm();
			});

			this.triggerHook('events_attached', this);
		},

		/**
		 * Open the modal
		 */
		openModal: function() {
			const self = this;
			const $modal = $('#gfpopup-modal');

			if ($modal.length === 0) {
				this.createModal();
				this.attachEvents();
			}

			// Populate forms list
			this.populateFormsList();

			$('#gfpopup-modal').addClass('active');
			this.triggerHook('modal_opened', this);
		},

		/**
		 * Close the modal
		 */
		closeModal: function() {
			const $modal = $('#gfpopup-modal');
			$modal.removeClass('active');

			// Reset state
			this.state.selectedFormId = null;
			$('#gfpopup-form-list li').removeClass('active');
			$('#gfpopup-form-preview').hide();
			$('#gfpopup-modal-insert').prop('disabled', true);

			this.triggerHook('modal_closed', this);
		},

		/**
		 * Populate forms list
		 */
		populateFormsList: function() {
			const self = this;
			const $list = $('#gfpopup-form-list');
			$list.empty();

			if (Object.keys(this.config.forms).length === 0) {
				$list.html(`<li style="text-align: center; cursor: default;">${this.config.strings.error || 'No forms found'}</li>`);
				return;
			}

			$.each(this.config.forms, function(formId, formTitle) {
				const $li = $(`
					<li data-form-id="${formId}">
						<div class="gfpopup-form-item-info">
							<div class="gfpopup-form-item-title">${self.escapeHtml(formTitle)}</div>
							<div class="gfpopup-form-item-id">ID: ${formId}</div>
						</div>
					</li>
				`);
				$list.append($li);
			});

			this.triggerHook('forms_list_populated', this);
		},

		/**
		 * Select a form
		 */
		selectForm: function(formId) {
			const self = this;

			// Update active state
			$('#gfpopup-form-list li').removeClass('active');
			$(`#gfpopup-form-list li[data-form-id="${formId}"]`).addClass('active');

			// Update state
			this.state.selectedFormId = formId;

			// Enable insert button
			$('#gfpopup-modal-insert').prop('disabled', false);

			// Load and show preview
			this.previewForm(formId);

			this.triggerHook('form_selected', {plugin: this, formId: formId});
		},

		/**
		 * Preview a form
		 */
		previewForm: function(formId) {
			const self = this;
			const $preview = $('#gfpopup-form-preview');

			if (!formId) return;

			$preview.html(`<div class="gfpopup-spinner"></div> ${this.config.strings.loading || 'Loading...'}`);
			$preview.show();

			$.ajax({
				url: this.config.ajaxUrl,
				type: 'POST',
				dataType: 'json',
				data: {
					action: 'gfpopup_preview_form',
					form_id: formId,
					nonce: this.config.nonce,
				},
				success: function(response) {
					if (response.success) {
						$preview.html(response.data.html);
						self.triggerHook('form_previewed', {plugin: self, formId: formId, html: response.data.html});
					} else {
						$preview.html(`<div class="gfpopup-error">${self.escapeHtml(response.data || self.config.strings.error || 'Error loading form')}</div>`);
					}
				},
				error: function() {
					$preview.html(`<div class="gfpopup-error">${self.config.strings.error || 'Error loading form'}</div>`);
				},
			});
		},

		/**
		 * Insert form
		 */
		insertForm: function() {
			const self = this;
			const formId = this.state.selectedFormId;

			if (!formId) {
				alert(this.config.strings.error || 'Please select a form');
				return;
			}

			this.state.isLoading = true;

			$.ajax({
				url: this.config.ajaxUrl,
				type: 'POST',
				dataType: 'json',
				data: {
					action: 'gfpopup_insert_form',
					form_id: formId,
					nonce: this.config.nonce,
				},
				success: function(response) {
					if (response.success) {
						self.handleFormInserted(response.data);
						self.closeModal();
					} else {
						alert(response.data || self.config.strings.error || 'Error inserting form');
					}
					self.state.isLoading = false;
				},
				error: function() {
					alert(self.config.strings.error || 'Error inserting form');
					self.state.isLoading = false;
				},
			});
		},

		/**
		 * Handle form insertion
		 */
		handleFormInserted: function(data) {
			const shortcode = data.shortcode;

			// Check if we're in Gutenberg/Block editor
			if (typeof wp !== 'undefined' && wp.blocks) {
				this.insertInBlockEditor(shortcode);
			}
			// Check if we're in classic editor
			else if (typeof tinymce !== 'undefined' && tinymce.activeEditor) {
				tinymce.activeEditor.execCommand('mceInsertContent', false, shortcode);
			}
			// Check if we have a textarea
			else if ($('#content').length > 0) {
				const $textarea = $('#content');
				$textarea.val($textarea.val() + '\n' + shortcode);
			}
			// Fallback: just alert the shortcode
			else {
				alert(`Form shortcode: ${shortcode}`);
			}

			this.triggerHook('form_inserted', {plugin: this, data: data, shortcode: shortcode});
		},

		/**
		 * Insert in Block Editor (Gutenberg)
		 */
		insertInBlockEditor: function(shortcode) {
			const { dispatch } = wp.data;
			const { createBlock } = wp.blocks;

			// Create a shortcode block
			const block = createBlock('core/shortcode', {
				text: shortcode,
			});

			// Insert the block
			dispatch('core/block-editor').insertBlocks(block);

			this.triggerHook('inserted_in_block_editor', {plugin: this, shortcode: shortcode});
		},

		/**
		 * Escape HTML
		 */
		escapeHtml: function(text) {
			const map = {
				'&': '&amp;',
				'<': '&lt;',
				'>': '&gt;',
				'"': '&quot;',
				"'": '&#039;',
			};
			return text.replace(/[&<>"']/g, function(m) {
				return map[m];
			});
		},

		/**
		 * Trigger custom hook
		 */
		triggerHook: function(hookName, data) {
			$(document).trigger('gfpopup_' + hookName, data);
		},
	};

	// Initialize when document is ready
	$(document).ready(function() {
		GFPopup.init();
	});

	// Expose GFPopup globally for extensibility
	window.GFPopup = GFPopup;

})(jQuery);
