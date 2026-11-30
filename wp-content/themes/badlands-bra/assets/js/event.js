(function () {
  function pad(n) {
    return n < 10 ? '0' + n : String(n)
  }

  function initCountdown(root) {
    var endsAttr = root.getAttribute('data-ends')
    if (!endsAttr) return

    var ends = Date.parse(endsAttr)
    if (isNaN(ends)) return

    var daysEl = root.querySelector('[data-days]')
    var hoursEl = root.querySelector('[data-hours]')
    var minsEl = root.querySelector('[data-mins]')
    var secsEl = root.querySelector('[data-secs]')
    var grid = root.querySelector('.bb-countdown__grid')
    var done = root.querySelector('[data-done]')
    var label = root.querySelector('.bb-countdown__label')
    var timerId = null

    function paint() {
      var diff = ends - Date.now()
        if (diff <= 0) {
        if (grid) grid.hidden = true
        if (label) label.hidden = true
        if (done) done.hidden = false
        root.classList.add('is-done')
        root.classList.remove('is-live')
        if (timerId) window.clearInterval(timerId)
        return
      }

      var totalSec = Math.floor(diff / 1000)
      var days = Math.floor(totalSec / 86400)
      var hours = Math.floor((totalSec % 86400) / 3600)
      var mins = Math.floor((totalSec % 3600) / 60)
      var secs = totalSec % 60

      if (daysEl) daysEl.textContent = pad(days)
      if (hoursEl) hoursEl.textContent = pad(hours)
      if (minsEl) minsEl.textContent = pad(mins)
      if (secsEl) secsEl.textContent = pad(secs)

      root.classList.add('is-live')
      root.classList.remove('is-done')
    }

    paint()
    timerId = window.setInterval(paint, 1000)
  }

  document.querySelectorAll('[data-bb-countdown]').forEach(initCountdown)

  var nodes = document.querySelectorAll('.bb-event-single .home-reveal')
  if (!nodes.length) return

  if (!('IntersectionObserver' in window)) {
    nodes.forEach(function (node) {
      node.classList.add('is-visible')
    })
    return
  }

  var observer = new IntersectionObserver(
    function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible')
          observer.unobserve(entry.target)
        }
      })
    },
    { threshold: 0, rootMargin: '0px 0px -8% 0px' }
  )

  nodes.forEach(function (node) {
    observer.observe(node)
  })
})()
