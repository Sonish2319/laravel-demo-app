   <div class="nav-menu-content">

       <div class="side-menu-nav">
           <div class="side-menu-title">Important Links</div>
           <div class="side-menu-items">

               @foreach ($other_link as $item)
                   <div class="item">
                       <div class="menu-title">
                           <a href="{{ $item->url }}" class="sub-btn active-menu">
                               {{ translate($item->title) }}
                           </a>
                       </div>
                   </div>
               @endforeach
           </div>
       </div>

       <div class="side-menu-nav">
           <div class="side-menu-title">Other Links</div>
           <div class="side-menu-items">

               @foreach ($important_link as $item)
                   <div class="item">
                       <div class="menu-title">
                           <a href="{{ $item->url }}" class="sub-btn active-menu">
                               {{ translate($item->title) }}
                           </a>
                       </div>
                   </div>
               @endforeach
           </div>
       </div>

       <div class="side-menu-nav">
           <div class="side-menu-title">Follow us</div>
           <div class="side-menu-items">
               <div class="top_socialicons">
                   {{-- <a href="https://facebook.com" target="_blank" aria-label="Facebook">
                       <i class="fab fa-facebook"></i>
                   </a>
                   <a href="https://youtube.com" target="_blank" aria-label="YouTube">
                       <i class="fab fa-youtube" style="color: #FF0000;"></i>
                   </a>
                   <a href="https://youtube.com" target="_blank" aria-label="YouTube">
                       <i class="fab fa-twitter"></i>
                   </a> --}}
                   @foreach ($social_link as $link)
                       @if (strpos($link->url, 'facebook.com') !== false)
                           <a href="{{ $link->url }}" target="_blank" aria-label="Facebook">
                               <i class="fab fa-facebook"></i>
                           </a>
                       @elseif (strpos($link->url, 'youtube.com') !== false)
                           <a href="{{ $link->url }}" target="_blank" aria-label="YouTube">
                               <i class="fab fa-youtube" style="color: #FF0000;"></i>
                           </a>
                       @elseif (strpos($link->url, 'twitter.com') !== false)
                           <a href="{{ $link->url }}" target="_blank" aria-label="Twitter">
                               <i class="fab fa-twitter"></i>
                           </a>
                       @endif
                   @endforeach
               </div>
           </div>
       </div>
       <!-- </div> -->
       <!-- </div> -->
       <!-- </section> -->
   </div>
