(function () {
  var form = document.getElementById('bb-apply-form')
  if (!form) return

  var steps = Array.prototype.slice.call(form.querySelectorAll('.bb-step'))
  var indicators = Array.prototype.slice.call(document.querySelectorAll('[data-step-indicator]'))
  var current = 1
  var total = steps.length

  function showStep(n) {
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

    var activeStep = form.querySelector('.bb-step.is-active')
    if (activeStep) {
      var focusable = activeStep.querySelector('input, select, textarea, button')
      if (focusable) focusable.focus({ preventScroll: true })
      activeStep.scrollIntoView({ block: 'nearest', behavior: 'smooth' })
    }
  }

  function clearStepErrors(stepEl) {
    stepEl.querySelectorAll('.is-invalid').forEach(function (el) {
      el.classList.remove('is-invalid')
    })
    var existing = stepEl.querySelector('.bb-step-error')
    if (existing) existing.remove()
  }

  function markInvalid(field) {
    field.classList.add('is-invalid')
    var wrap = field.closest('.bb-field, .bb-field--check, .bb-field--set')
    if (wrap) wrap.classList.add('is-invalid')
  }

  function validateStep(n) {
    var stepEl = form.querySelector('.bb-step[data-step="' + n + '"]')
    if (!stepEl) return true

    clearStepErrors(stepEl)

    var required = stepEl.querySelectorAll('[required]')
    var firstBad = null

    required.forEach(function (field) {
      var ok = true
      if (field.type === 'checkbox') {
        ok = field.checked
      } else if (field.type === 'file') {
        ok = field.files && field.files.length > 0
      } else {
        ok = String(field.value || '').trim() !== ''
        if (ok && field.type === 'email') {
          ok = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value.trim())
        }
      }
      if (!ok) {
        markInvalid(field)
        if (!firstBad) firstBad = field
      }
    })

    if (firstBad) {
      var msg = document.createElement('p')
      msg.className = 'bb-step-error'
      msg.setAttribute('role', 'alert')
      msg.textContent = 'Complete the highlighted fields before continuing.'
      stepEl.querySelector('.bb-step__head').appendChild(msg)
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
    if (!validateStep(current)) {
      event.preventDefault()
      return
    }
    // Ensure earlier steps still pass if someone bypasses UI.
    for (var i = 1; i <= total; i += 1) {
      if (!validateStep(i)) {
        event.preventDefault()
        showStep(i)
        return
      }
    }
  })

  showStep(1)
})()
