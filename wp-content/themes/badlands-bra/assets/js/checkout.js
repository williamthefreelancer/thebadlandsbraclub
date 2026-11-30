(function ($) {
  var form = document.querySelector('form.bb-checkout-form')
  if (!form) return

  var steps = Array.prototype.slice.call(form.querySelectorAll('.bb-step[data-step]'))
  var indicators = Array.prototype.slice.call(document.querySelectorAll('.bb-steps--checkout [data-step-indicator]'))
  var i18n = (window.badlandsBraCheckout && window.badlandsBraCheckout.i18n) || {}
  var current = 1
  var total = steps.length
  var suppressUpdate = false

  function stepEl(n) {
    return form.querySelector('.bb-step[data-step="' + n + '"]')
  }

  function showStep(n, options) {
    var opts = options || {}
    var previous = current
    current = Math.min(Math.max(n, 1), total)
    form.setAttribute('data-current-step', String(current))

    steps.forEach(function (step) {
      var num = Number(step.getAttribute('data-step'))
      var active = num === current
      step.classList.toggle('is-active', active)
      if (active) {
        step.removeAttribute('hidden')
      } else {
        step.setAttribute('hidden', '')
      }
    })

    indicators.forEach(function (item) {
      var num = Number(item.getAttribute('data-step-indicator'))
      item.classList.toggle('is-active', num === current)
      item.classList.toggle('is-complete', num < current)
    })

    if (!opts.silent) {
      var activeStep = stepEl(current)
      if (activeStep) {
        var focusable = activeStep.querySelector('input:not([type="hidden"]), select, textarea, button')
        if (focusable) {
          try {
            focusable.focus({ preventScroll: true })
          } catch (e) {
            focusable.focus()
          }
        }
        activeStep.scrollIntoView({ block: 'nearest', behavior: 'smooth' })
      }
    }

    // Refresh totals/payment when entering review or payment — not when restoring after AJAX.
    if (!opts.silent && !suppressUpdate && current >= 2 && current !== previous && window.jQuery) {
      $(document.body).trigger('update_checkout')
    }
  }

  function clearStepErrors(step) {
    step.querySelectorAll('.is-invalid, .woocommerce-invalid').forEach(function (el) {
      el.classList.remove('is-invalid', 'woocommerce-invalid', 'woocommerce-invalid-required-field')
    })
    var existing = step.querySelector('.bb-step-error')
    if (existing) existing.remove()
  }

  function markInvalid(field) {
    field.classList.add('is-invalid', 'woocommerce-invalid')
    var row = field.closest('.form-row, .bb-field, .bb-field--check')
    if (row) row.classList.add('is-invalid', 'woocommerce-invalid')
  }

  function fieldVisible(field) {
    if (field.disabled) return false
    if (field.type === 'hidden') return false
    if (field.getAttribute('type') === 'hidden') return false

    var shipBox = document.getElementById('ship-to-different-address-checkbox')
    if (shipBox && !shipBox.checked && field.closest('.shipping_address, .woocommerce-shipping-fields .shipping_address')) {
      return false
    }

    var accountBox = document.getElementById('createaccount')
    if (accountBox && !accountBox.checked && field.closest('.create-account')) {
      return false
    }

    var style = window.getComputedStyle(field)
    if (style.display === 'none' || style.visibility === 'hidden') return false

    return true
  }

  function isEmpty(field) {
    if (field.type === 'checkbox' || field.type === 'radio') {
      if (field.type === 'radio') {
        var group = form.querySelectorAll('input[type="radio"][name="' + field.name + '"]')
        return !Array.prototype.some.call(group, function (r) {
          return r.checked
        })
      }
      return !field.checked
    }
    return String(field.value || '').trim() === ''
  }

  function validateStep(n) {
    var step = stepEl(n)
    if (!step) return true

    clearStepErrors(step)

    var candidates = step.querySelectorAll(
      '.validate-required input, .validate-required select, .validate-required textarea, input[required], select[required], textarea[required]'
    )
    var firstBad = null
    var seenRadios = {}

    candidates.forEach(function (field) {
      if (!fieldVisible(field)) return
      if (field.type === 'radio') {
        if (seenRadios[field.name]) return
        seenRadios[field.name] = true
      }

      var ok = !isEmpty(field)
      if (ok && field.type === 'email') {
        ok = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value.trim())
      }

      if (!ok) {
        markInvalid(field)
        if (!firstBad) firstBad = field
      }
    })

    if (n === 3) {
      var paymentNeeded = step.querySelector('.wc_payment_methods')
      if (paymentNeeded) {
        var chosen = step.querySelector('input[name="payment_method"]:checked')
        if (!chosen) {
          var msgPay = document.createElement('p')
          msgPay.className = 'bb-step-error'
          msgPay.setAttribute('role', 'alert')
          msgPay.textContent = i18n.paymentError || 'Choose a payment method before placing your order.'
          var headPay = step.querySelector('.bb-step__head')
          if (headPay) headPay.appendChild(msgPay)
          return false
        }
      }
    }

    if (firstBad) {
      var msg = document.createElement('p')
      msg.className = 'bb-step-error'
      msg.setAttribute('role', 'alert')
      msg.textContent = i18n.stepError || 'Complete the highlighted fields before continuing.'
      var head = step.querySelector('.bb-step__head')
      if (head) head.appendChild(msg)
      firstBad.focus()
      return false
    }

    return true
  }

  form.querySelectorAll('[data-next-step]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (!validateStep(current)) return
      showStep(current + 1)
    })
  })

  form.querySelectorAll('[data-prev-step]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      showStep(current - 1)
    })
  })

  form.addEventListener('submit', function (event) {
    if (current < total) {
      event.preventDefault()
      if (validateStep(current)) showStep(current + 1)
      return
    }

    if (!validateStep(current)) {
      event.preventDefault()
      return
    }

    for (var i = 1; i <= total; i += 1) {
      if (!validateStep(i)) {
        event.preventDefault()
        showStep(i)
        return
      }
    }
  })

  // After a failed server-side checkout, open the step that has the error.
  var invalid = form.querySelector(
    '.woocommerce-invalid, .woocommerce-invalid-required-field, .woocommerce-NoticeGroup-checkout'
  )
  if (invalid) {
    var errStep = invalid.closest('.bb-step[data-step]')
    if (errStep) {
      showStep(Number(errStep.getAttribute('data-step')) || 1)
    } else if (document.querySelector('.woocommerce-NoticeGroup-checkout .woocommerce-error')) {
      // Prefer payment if notices mention payment; otherwise contact.
      showStep(1)
    } else {
      showStep(1)
    }
  } else {
    showStep(1)
  }

  // Keep stepped UI intact when WC refreshes payment / review fragments.
  $(document.body).on('updated_checkout', function () {
    suppressUpdate = true
    showStep(current, { silent: true })
    suppressUpdate = false
  })
})(window.jQuery)
