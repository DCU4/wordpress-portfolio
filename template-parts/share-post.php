<button class="button-secondary share-wrapper">Share
  <div id="share-video" class="share-section">

    <!-- <a href="https://www.facebook.com/sharer/sharer.php?u=<?php // echo get_the_permalink(); ?>" target="_blank">
      <svg width="16" height="30" viewBox="0 0 16 30" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M10.5925 29.9972V16.8727H14.95L15.7804 11.4426H10.5925V7.92048C10.5925 6.43645 11.316 4.98634 13.6411 4.98634H16V0.367474C16 0.367474 13.8607 0 11.8142 0C7.54117 0 4.74877 2.60058 4.74877 7.30708V11.4454H0V16.8755H4.74877V30H10.5925V29.9972Z" fill="white" />
      </svg>
    </a>

    <a
      target="_blank"
      href="https://twitter.com/share?ref_src=twsrc%5Etfw"
      class="twitter-share-button"
      data-url="<?php // echo get_the_permalink(); ?>"
      data-related="keep memory alive"
      data-show-count="false">
      <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M17.7627 12.7579L28.5948 0.165527H26.0269L16.6219 11.0995L9.11037 0.165527H0.446289L11.8076 16.6978L0.446289 29.9018H3.01415L12.9484 18.3562L20.8833 29.9018H29.5474L17.7666 12.7579H17.7627ZM14.25 16.8429L13.0974 15.1963L3.93937 2.09828H7.88329L15.2732 12.6716L16.4258 14.3182L26.0347 28.0592H22.0908L14.25 16.8468V16.8429Z" fill="white" />
      </svg>
    </a>

    <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php // echo get_the_permalink(); ?>" class="linked-in-link" target="_blank">
      <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0.912746 9.76576H6.52676V27.8035H0.912746V9.76576ZM3.71975 0.799805C5.5153 0.799805 6.96976 2.2582 6.96976 4.04982C6.96976 5.84144 5.5153 7.30375 3.71975 7.30375C1.92421 7.30375 0.46582 5.84536 0.46582 4.04982C0.46582 2.25428 1.92029 0.799805 3.71975 0.799805Z" fill="white" />
        <path d="M10.0435 9.76577H15.4222V12.2317H15.4967C16.2455 10.8125 18.0764 9.31885 20.805 9.31885C26.4817 9.31885 27.5284 13.0511 27.5284 17.9084V27.7996H21.9262V19.0297C21.9262 16.9362 21.887 14.2468 19.0133 14.2468C16.1397 14.2468 15.6496 16.5245 15.6496 18.8768V27.7996H10.0474V9.76185L10.0435 9.76577Z" fill="white" />
      </svg>
    </a> -->

    <a href="<?php echo esc_url(get_the_permalink()); ?>" aria-label="Copy <?php echo esc_attr(get_the_title()); ?> link to clipboard" class="copy-link">
      <svg xmlns="http://www.w3.org/2000/svg" width="18.828" height="18.828" viewBox="0 0 18.828 18.828">
        <g id="Group_663" data-name="Group 663" transform="translate(-1262.974 -729.251)">
          <path id="Path_89" data-name="Path 89" d="M1273.9,742.516l-4.149,4.149-5.366-5.366,4.149-4.149" fill="none" stroke="#ffffff" stroke-width="2" />
          <path id="Path_90" data-name="Path 90" d="M1270.873,734.814l4.149-4.149,5.366,5.366-4.149,4.149" fill="none" stroke="#ffffff" stroke-width="2" />
          <line id="Line_142" data-name="Line 142" y1="6.386" x2="6.386" transform="translate(1269.245 735.423)" fill="none" stroke="#ffffff" stroke-width="2" />
        </g>
      </svg>
      <span>Copied</span>
    </a>

  </div>
</button>