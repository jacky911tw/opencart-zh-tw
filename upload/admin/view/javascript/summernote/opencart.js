$(document).ready(function() {
	// Override summernotes image manager
	$('[data-toggle=\'summernote\']').each(function() {
		var element = this;

		if ($(this).attr('data-lang') && $(this).attr('data-lang')!='en-gb') {
			$('head').append('<script type="text/javascript" src="view/javascript/summernote/lang/summernote-' + $(this).attr('data-lang') + '.min.js"></script>');
		}

		$(element).summernote({
			lang: $(this).attr('data-lang'),
			disableDragAndDrop: true,
			height: 300,
			emptyPara: '',
			codemirror: { // codemirror options
				mode: 'text/html',
				htmlMode: true,
				lineNumbers: true,
				theme: 'monokai'
			},
			// [zh-tw] 加入台灣常用中文字體（保留 CSS 實際字體名稱以相容 Google Fonts 與跨平台瀏覽器）
			fontNames: ['Noto Sans TC', '微軟正黑體', '新細明體', '標楷體', 'PingFang TC', 'Arial', 'Arial Black', 'Comic Sans MS', 'Courier New', 'Helvetica Neue', 'Helvetica', 'Impact', 'Tahoma', 'Times New Roman', 'Verdana'],
			fontNamesIgnoreCheck: ['Noto Sans TC', '微軟正黑體', '新細明體', '標楷體', 'PingFang TC'],
			fontSizes: ['8', '9', '10', '11', '12', '13', '14', '16', '18', '20', '24', '30', '36', '48' , '64'],
			toolbar: [
				['style', ['style']],
				['font', ['bold', 'underline', 'italic', 'clear']],
				['fontname', ['fontname']],
				['fontsize', ['fontsize']],
				['color', ['color']],
				['para', ['ul', 'ol', 'paragraph']],
				['table', ['table']],
				['insert', ['link', 'image', 'video']],
				['view', ['fullscreen', 'codeview', 'help']]
			],
			popover: {
				image: [
					['custom', ['imageAttributes']],
					['resize', ['resizeFull', 'resizeHalf', 'resizeQuarter', 'resizeNone']],
					['float', ['floatLeft', 'floatRight', 'floatNone']],
					['remove', ['removeMedia']]
				],
				link: [['link', ['linkDialogShow', 'unlink']]],
				table: [
					['add', ['addRowDown', 'addRowUp', 'addColLeft', 'addColRight']],
					['delete', ['deleteRow', 'deleteCol', 'deleteTable']]
				],
			},
			buttons: {
    			image: function() {
					var ui = $.summernote.ui;

					// create button
					var button = ui.button({
						contents: '<i class="note-icon-picture" />',
						tooltip: $.summernote.lang[$.summernote.options.lang].image.image,
						click: function () {
							$('#modal-image').remove();

							$.ajax({
								url: 'index.php?route=common/filemanager&user_token=' + getURLVar('user_token'),
								dataType: 'html',
								beforeSend: function() {
									$('#button-image i').replaceWith('<i class="fa fa-circle-o-notch fa-spin"></i>');
									$('#button-image').prop('disabled', true);
								},
								complete: function() {
									$('#button-image i').replaceWith('<i class="fa fa-upload"></i>');
									$('#button-image').prop('disabled', false);
								},
								success: function(html) {
									$('body').append('<div id="modal-image" class="modal">' + html + '</div>');

									$('#modal-image').modal('show');

									$('#modal-image').delegate('a.thumbnail', 'click', function(e) {
										e.preventDefault();

										$(element).summernote('insertImage', $(this).attr('href'));

										$('#modal-image').modal('hide');
									});
								}
							});
						}
					});

					return button.render();
				}
  			},
			// [zh-tw] 選單顯示中文別名，點選後仍套用標準 CSS font-family 名稱
			callbacks: {
				onInit: function() {
					var fontLabels = {
						'Noto Sans TC': '思源黑體 (Noto Sans TC)',
						'PingFang TC': '蘋方-繁 (PingFang TC)'
					};
					var $menu = $(element).next('.note-editor').find('.dropdown-fontname');
					$.each(fontLabels, function(val, label) {
						$menu.find('a[data-value="' + val + '"] > span').text(label);
					});
				}
			}
		});
	});

	$(document).on('submit', 'form', function() {
		$('[data-toggle=\'summernote\']').each(function() {
			if ($(this).summernote('codeview.isActivated')) {
				$(this).summernote('codeview.deactivate'); 
			}
		});
	});
});
