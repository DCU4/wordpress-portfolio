document.addEventListener("DOMContentLoaded", () => {
  'use strict';

  const form = document.querySelector("#video-grid-filter");

  if (form) {
    const radios = form.querySelectorAll('input[type=radio]');
    radios.forEach(rad => {
      rad.addEventListener('change', () => {
        filterVideos(form);
      });
    });

    const filterVideos = (form) => {
      fetch(form.getAttribute('action'), {
        method: 'POST',
        body: new FormData(form)
      })
      .then(res => res.text())
      .then(data => {
        document.querySelector('#results').classList.remove('searching');
        document.querySelector('.spinner').classList.remove('searching');
        document.querySelector('#results').innerHTML = data;
      })
      .catch(error => console.error('Error:', error));
  
      document.querySelector('#results').classList.add('searching');
      document.querySelector('.spinner').classList.add('searching');
    }
  }

    // pagination
    document.addEventListener('click', function(e) {
    if (e.target.matches('.pagination a')) {
      e.preventDefault();
      const page = new URL(e.target.href).searchParams.get('paged');
      const formData = new FormData(form);
      formData.append('action', 'videos_ajax_pagination');
      formData.append('page', page);
      fetch(form.getAttribute('action'), {
        method: 'POST',
        body: formData
      })
      .then(response => response.text())
      .then(data => {
        document.querySelector('#results').classList.remove('searching');
        document.querySelector('.spinner').classList.remove('searching');
        document.querySelector('#results').innerHTML = data;
      });
      if (form) {
        form.scrollIntoView({block: "center", inline: "nearest"});
      } else {
        document.querySelector('#results').parentElement.scrollIntoView({block: "start", inline: "nearest"});
      }
      document.querySelector('#results').classList.add('searching');
      document.querySelector('.spinner').classList.add('searching');
    }
  });
});
