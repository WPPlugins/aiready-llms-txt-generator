/* LLMs.txt Generator – Admin JS (i18n-ready) */
(function ($) {
  'use strict';

  const cfg = window.llmstxtAdmin || {};
  const s   = cfg.strings || {};

  // ── Generate ──────────────────────────────────────────────────────────────
  $('#llmstxt-btn-generate').on('click', function () {
    const $btn = $(this);
    const $msg = $('#llmstxt-msg');
    $btn.prop('disabled', true).text(s.generating || 'Generating…');
    $msg.removeClass('llmstxt-msg--success llmstxt-msg--error').text('');

    $.post(cfg.ajaxUrl, { action: 'llmstxt_generate', nonce: cfg.nonce })
    .done(function (res) {
      if (res.success) {
        $msg.addClass('llmstxt-msg--success').text(
          s.success + (res.data.lines ? ' · ' + res.data.lines + ' ' + (s.lines || 'lines') : '')
        );
        // Update status indicator without full reload
        $('.llmstxt-status__indicator')
          .removeClass('llmstxt-status__indicator--warn')
          .addClass('llmstxt-status__indicator--ok');
        $('.llmstxt-status__info strong').text(s.isLive || 'llms.txt is live');
        if (res.data.updated) {
          $('.llmstxt-status__meta').first().text( // v1.8.3: only the first line, not the drill-down and auto-update lines

            (s.lastUpdated || 'Last updated:') + ' ' + res.data.updated +
            ' · ' + res.data.lines + ' ' + (s.lines || 'lines')
          );
        }
      } else {
        $msg.addClass('llmstxt-msg--error').text((s.error || 'Error') + ': ' + res.data);
      }
    })
    .fail(function () {
      $msg.addClass('llmstxt-msg--error').text((s.error || 'Error') + ': ' + (s.networkError || 'network error'));
    })
    .always(function () {
      $btn.prop('disabled', false).text(s.generateBtn || '⚡ Generate Now');
    });
  });

  // ── Preview ───────────────────────────────────────────────────────────────
  $('#llmstxt-btn-preview').on('click', function () {
    const $btn  = $(this);
    const $pane = $('#llmstxt-preview-pane');

    if ($pane.is(':visible')) {
      $pane.hide();
      $btn.text(s.previewBtn || '👁 Preview');
      return;
    }

    $btn.prop('disabled', true).text(s.previewLoading || 'Loading…');

    $.post(cfg.ajaxUrl, { action: 'llmstxt_preview', nonce: cfg.nonce })
    .done(function (res) {
      if (res.success) {
        $('#llmstxt-preview-content').text(res.data.content);
        $pane.show();
      }
    })
    .always(function () {
      $btn.prop('disabled', false).text(s.previewBtn || '👁 Preview');
    });
  });

  $('#llmstxt-preview-close').on('click', function () {
    $('#llmstxt-preview-pane').hide();
  });

  // ── Verify Pro Key ────────────────────────────────────────────────────────
  $('#llmstxt-btn-verify').on('click', function () {
    const $btn    = $(this);
    const $status = $('#llmstxt-key-status');
    const key     = $('#llmstxt_pro_key').val().trim();

    if (!key) {
      $status.css('color', '#991b1b').text(s.enterKey || 'Please enter a key first.');
      return;
    }

    $btn.prop('disabled', true).text(s.verifying || 'Verifying…');
    $status.css('color', '').text('');

    $.post(cfg.ajaxUrl, { action: 'llmstxt_verify_key', nonce: cfg.nonce, key: key })
    .done(function (res) {
      if (res.success) {
        const data     = res.data || {};
        const plan     = data.plan || '';
        const tier     = data.tier || 'pro';
        const features = data.features || {};
        const maxUrls  = features.maxUrls || 0;
        const email    = data.email || '';
        const expires  = data.expires || '';
        const isTrial  = /trial/i.test(plan);

        const tierLabel = isTrial           ? (s.tierTrial    || '30-day trial (Pro Business)')
                        : tier === 'solo'   ? (s.tierSolo     || 'Pro Solo')
                        : tier === 'agency' ? (s.tierAgency   || 'Agency')
                        :                     (s.tierBusiness || 'Pro Business');
        const urlLine = ''; // v1.9.1: no per-plan URL limit in the plugin (a Pro run reads the same amount in every plan)

        $status.css('color', '#166534').text(
          (s.keyValid || '✅ Pro key valid') + ' · ' + tierLabel + urlLine + ' · ' + (s.saving || 'Saving…')
        );
        $.post(cfg.ajaxUrl, {
          action:   'llmstxt_save_key',
          nonce:    cfg.nonce,
          key:      key,
          plan:     plan,
          tier:     tier,
          max_urls: maxUrls,
          email:    email,
          expires:  expires,
        }).always(function () { location.reload(); });
      } else {
        $status.css('color', '#991b1b').text((s.keyInvalid || '❌ Invalid key') + ': ' + res.data);
        $btn.prop('disabled', false).text(s.verifyBtn || 'Verify');
      }
    })
    .fail(function () {
      $status.css('color', '#991b1b').text((s.error || 'Error') + ': ' + (s.networkError || 'network error'));
      $btn.prop('disabled', false).text(s.verifyBtn || 'Verify');
    });
  });

  // ── Mode radio: show/hide Pro fields ──────────────────────────────────────
  $('input[name="llmstxt_settings[mode]"]').on('change', function () {
    const isPro = $(this).val() === 'pro';
    $('.llmstxt-pro-only').toggle(isPro);
    $('.llmstxt-radio').removeClass('llmstxt-radio--active');
    $(this).closest('.llmstxt-radio').addClass('llmstxt-radio--active');
  });

  // ── Dismiss notice ────────────────────────────────────────────────────────
  $(document).on('click', '[data-llmstxt-notice] .notice-dismiss', function () {
    $.post(cfg.ajaxUrl, { action: 'llmstxt_dismiss_notice', nonce: cfg.nonce });
  });

  // ── v1.7.2: one-time review request (later = 30 days, done/never = permanent) ──
  function reviewNotice(state) {
    $.post(cfg.ajaxUrl, { action: 'llmstxt_review_notice', nonce: cfg.nonce, state: state });
    $('[data-llmstxt-review-notice]').slideUp(150);
  }
  $(document).on('click', '[data-llmstxt-review-notice] [data-llmstxt-review]', function () {
    reviewNotice($(this).data('llmstxt-review'));           // link keeps its default (opens WP.org)
  });
  $(document).on('click', '[data-llmstxt-review-notice] .notice-dismiss', function () {
    reviewNotice('later');
  });

}(jQuery));
