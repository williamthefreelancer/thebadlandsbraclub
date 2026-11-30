(function () {
  var nodes = document.querySelectorAll('.home-reveal')
  if (nodes.length) {
    if (!('IntersectionObserver' in window)) {
      nodes.forEach(function (node) {
        node.classList.add('is-visible')
      })
    } else {
      var observer = new IntersectionObserver(
        function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              entry.target.classList.add('is-visible')
              observer.unobserve(entry.target)
            }
          })
        },
        // threshold 0: tall sections (gatherings + rules) still reveal as soon as they enter view
        { threshold: 0, rootMargin: '0px 0px -5% 0px' }
      )

      nodes.forEach(function (node) {
        observer.observe(node)
      })
    }
  }

  var standards = document.querySelector('[data-home-standards]')
  if (!standards) return

  var tabs = Array.prototype.slice.call(standards.querySelectorAll('[data-home-tab]'))
  var panels = Array.prototype.slice.call(standards.querySelectorAll('[data-home-panel]'))

  function activateTab(nextId, focusTab) {
    tabs.forEach(function (tab) {
      var active = tab.getAttribute('data-home-tab') === nextId
      tab.classList.toggle('is-active', active)
      tab.setAttribute('aria-selected', active ? 'true' : 'false')
      tab.tabIndex = active ? 0 : -1
      if (active && focusTab) tab.focus()
    })

    panels.forEach(function (panel) {
      var active = panel.getAttribute('data-home-panel') === nextId
      panel.classList.toggle('is-active', active)
      if (active) {
        panel.removeAttribute('hidden')
      } else {
        panel.setAttribute('hidden', '')
      }
    })
  }

  tabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      activateTab(tab.getAttribute('data-home-tab'), false)
    })

    tab.addEventListener('keydown', function (event) {
      var index = tabs.indexOf(tab)
      var nextIndex = index

      if (event.key === 'ArrowRight' || event.key === 'ArrowDown') {
        nextIndex = (index + 1) % tabs.length
      } else if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') {
        nextIndex = (index - 1 + tabs.length) % tabs.length
      } else if (event.key === 'Home') {
        nextIndex = 0
      } else if (event.key === 'End') {
        nextIndex = tabs.length - 1
      } else {
        return
      }

      event.preventDefault()
      activateTab(tabs[nextIndex].getAttribute('data-home-tab'), true)
    })
  })
})()
