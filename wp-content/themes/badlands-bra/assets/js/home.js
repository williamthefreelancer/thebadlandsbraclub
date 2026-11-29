(function () {
  var nodes = document.querySelectorAll('.home-reveal')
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
    { threshold: 0.16, rootMargin: '0px 0px -8% 0px' }
  )

  nodes.forEach(function (node) {
    observer.observe(node)
  })
})()
