document.addEventListener('DOMContentLoaded', function () {
  // Hap/mbyllja e menusë mobile menaxhohet nga Bootstrap.
  document.querySelectorAll('a[href="#"]').forEach(function(link){link.addEventListener('click',function(e){e.preventDefault();});});
});
