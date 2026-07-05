(function ($) {
  "use strict";

    // Generate AI Image
    $(document).on('click', '.generateAiImage', function() {
        const $btn = $(this);
        const prompt = $btn.closest('.prompt_field').find('.prompt').val();
        const url = $btn.data('action');

        if (!prompt) {
            notify('error', '{{ __("Please enter a prompt") }}');
        }

        $btn.find('.loader2').removeClass('d-none');

        $.ajax({
            url: url,
            method: 'GET',
            data: { prompt: prompt },
            success: function(response) {

                console.log(response);
                $btn.find('.loader2').addClass('d-none');

                if (response.status === 'success') {
                    const previewElement = `
                        <div class="media-item position-relative" data-name="${response.filename}">
                            <img src="${response.url}" class="preview-thumb rounded" width="120" height="120" style="object-fit: cover;">
                            <span class="remove-media position-absolute top-0 end-0 bg-danger text-white px-2 rounded-circle" style="cursor:pointer;">×</span>
                            <input type="hidden" name="ai_media[]" value="${response.filename}">
                        </div>
                    `;
                    $('.create_post_widget_wrapper').append(previewElement);
                    $('#aiImageModal').modal('hide');
                } else {
                    notify('error', response.message || '{{ __("Failed to generate image") }}');
                }
            },
            error: function(err) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessage = "";
                    $.each(errors, function (key, messages) {
                        notify('error', messages[0]);
                    });
                } else {
                    let errorMessage = xhr.responseJSON.message || "Something went wrong.";
                    notify('error', errorMessage);
                }
                $btn.find('.loader2').addClass('d-none');
            }
        });
    });

    // Remove Generated Image
    $(document).on('click', '.remove-media', function() {
        const $media = $(this).closest('.media-item');
        const filename = $media.data('name');

        $media.remove(); // remove from UI

        // Optional: remove from server
        $.ajax({
            url: "{{ route('user.posts.remove.ai.image') }}",
            method: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                filename: filename
            },
            success: function(resp) {
                console.log('Image removed', filename);
                notify('success', resp.message);
            },
            error: function(err) { console.error('Failed to remove image', err); }
        });
    });

    const $displaySpan = $('#selected_datetime');
    const $hiddenInput = $('#schedule_datetime');

    $displaySpan.daterangepicker({
        timePicker: true,
        timePicker24Hour: false,
        showDropdowns: true,
        drops: 'up',
        autoUpdateInput: false,
        singleDatePicker: true,
            buttonClasses: "btn btn--sm",
                applyButtonClasses: "btn--base",
                cancelClass: "btn--danger",
        minDate: moment(),
        locale: {
            format: 'DD MMM, YYYY - hh:mm A',
            cancelLabel: 'Clear'
        }
    });


    $displaySpan.on('apply.daterangepicker', function(ev, picker) {
        const startDate = picker.startDate.format('DD MMM, YYYY - hh:mm A');
        const endDate = picker.endDate.format('DD MMM, YYYY - hh:mm A');
        $displaySpan.html(`<i class="fa-regular fa-clock"></i> ${startDate}`);
        $hiddenInput.val(picker.startDate.format('YYYY-MM-DD HH:mm'));
    });

    $displaySpan.on('cancel.daterangepicker', function(ev, picker) {
        $displaySpan.html('<i class="fa-regular fa-clock"></i> —');
        $hiddenInput.val('');
    });

    let modalMode = "manual";


    $(document).on("click", ".openTagModal", function () {
        modalMode = "manual";
        $(".prompt_field").addClass("d-none");
        $("#tagModal").modal("show");
    });

    $(document).on("click", ".openAiTagModal", function () {
        modalMode = "ai";
        $(".prompt_field").removeClass("d-none");
        $("#tagModal").modal("show");
    });

    // ---- ADD SELECTED TAGS ----
    $(".add_hashtag").on("click", function () {
        let input = $(".hashtag_input");
        let oldVal = input.val();

        $(".hashtagCheck:checked").each(function () {
            let value = $(this).val();
            oldVal += (oldVal ? " " : "") + value;
            $(this).prop("checked", false);
        });

        input.val(oldVal);
        $(".generated_tags_wrapper").empty();
        $(this).addClass("d-none");
        $(".generated_tags_content").addClass("d-none");
    });

    // ---- FINAL SUBMIT ----
    $(".hashtagSubmit").on("click", function () {
        let modal = $("#tagModal");
        let hashtags = $('.hashtag_input').val().trim();

        $("#tags").val(hashtags);

        // Update preview hashtag display
        $('.hashtag-preview').text(hashtags);

        $(".platform-preview .hashtag-preview").toggleClass("d-none", hashtags.length === 0).text(hashtags);
        modal.modal("hide");
    });


    // ---- GENERATE HASHTAGS VIA CONTROLLER ----
    $(".generateHashtag").on("click", function () {
        let prompt = $(".prompt").val();

        if (!prompt) {
            notify("error", "Please enter a topic or prompt.");
            return;
        }

        let action = $(this).data("action");

        $.ajax({
            url: action,
            type: "GET",
            data: {
                prompt: prompt
            },
            beforeSend: function () {
                $(".generateHashtag i").addClass("d-none");
                $(".loader2").removeClass("d-none");
            },
            success: function (response) {
                $(".generated_tags_wrapper").html("");

                response.data.hashTags.forEach(function (tag) {
                    $(".generated_tags_wrapper").append(`
                        <div class="form-check">
                        <input type="checkbox" id="${tag}" class="form-check-input hashtagCheck" value="${tag}">
                        <label for="${tag}" class="form-check-label">${tag}</label>
                        </div>
                    `);
                });

                $(".tag_input_warp").removeClass("col-lg-12").addClass("col-lg-6");
                $(".generated_tags_content").removeClass("d-none");
                $(".add_hashtag").removeClass("d-none");
                $(".prompt").val("");

                $(".generateHashtag i").removeClass("d-none");
                $(".loader2").addClass("d-none");
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessage = "";
                    $.each(errors, function (key, messages) {
                        notify('error', messages[0]);
                    });
                } else {
                    let errorMessage = xhr.responseJSON.message || "Something went wrong.";
                    notify('error', errorMessage);
                }
                $(".generateHashtag i").removeClass("d-none");
                $(".loader2").addClass("d-none");
            }
        });
    });


    $(document).on("input", ".post-content", function () {
        let val = $(this).val().trim();
        $(".content-preview").html(val || "Your post will be displayed here");
    });

    $(".generate-content").on("click", function () {
        let prompt = $("#prompts").val();
        let language = $("#language").val();
        let tone = $("select[name='tone']").val();
        let creativity = $("select[name='ai_creativity']").val();
        let length = $("input[type='number']").val();
        let action = $(this).data("action");

        if (!prompt) {
            notify("error", "Please enter a prompt.");
            return;
        }
        if (!language) {
            notify("error", "Please select an output language.");
            return;
        }
        if (!tone) {
            notify("error", "Please select a tone of voice.");
            return;
        }

        $.ajax({
            url: action,
            type: "GET",
            data: {
                prompt: prompt,
                language: language,
                tone: tone,
                creativity: creativity,
                length: length,
            },
            beforeSend: function () {
                $(".loader3").removeClass("d-none");
                $(".generate-content").attr("disabled", true);
            },
            success: function (response) {
                $(".loader3").addClass("d-none");
                $(".generate-content").attr("disabled", false);

                if (response.status === "error") {
                    notify("error", response.message);
                    return;
                }

                if (response.status === "success") {
                    let generated = response.data.content.trim();
                    let oldContent = $(".post-content").val().trim();
                    let newContent = generated;
                    $(".post-content").val(newContent);
                    $(".content-preview").html(newContent);
                    $("#prompts").val("");
                    $("#exampleModal").modal("hide");
                }
            },
            error: function (xhr, status, error) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessage = "";
                    $.each(errors, function (key, messages) {
                        notify('error', messages[0]);
                    });
                } else {
                    let errorMessage = xhr.responseJSON.message || "Something went wrong.";
                    notify('error', errorMessage);
                }

                $(".loader3").addClass("d-none");
                $(".generate-content").attr("disabled", false);
            },
        });
    });

})(jQuery);
