# Album Detail Redesign Brief

## Objective
Redesign the `album_detail.php` page to provide a high-end, immersive music streaming experience similar to Spotify or Tidal. The page should look modern, premium, and visually engaging while maintaining existing functionality.

## Target Audience
Music enthusiasts who appreciate high-quality visual presentation and smooth user interfaces.

## Aesthetic Direction
- **Immersive Dark Theme**: Deep dark backgrounds with subtle gradients.
- **Glassmorphism**: Use semi-transparent, blurred elements (`backdrop-filter: blur()`) for panels and headers.
- **Depth & Dimension**: Subtle shadows, border-glows, and "floating" elements.
- **Typography**: 
  - Large, bold headings for album titles (font-weight 900, tight tracking).
  - Clear, readable sans-serif for tracklists and meta-information.
- **Dynamic Feeling**: The background should feel like it belongs to the album art (e.g., a blurred, large version of the cover).

## Content Structure
1.  **Immersive Hero Header**:
    - Large, high-resolution album cover (left-aligned, rounded corners, soft shadow).
    - Content (right of cover):
        - Small "ALBUM" label.
        - Massive, bold album title.
        - Artist name (clickable link to `artist_detail.php?id={id}`).
        - Meta-info row: Year, Genre, Track Count, Total Duration.
    - Large "Play Album" button (prominent, high contrast).
    - Secondary buttons (Like/Heart, Share/More).
2.  **Clean, High-Fidelity Tracklist**:
    - Header row: #, Title, Plays, Duration, Actions.
    - Rows:
        - Hover highlight state (subtle background change).
        - Track index (#) should change to a play icon on hover.
        - Title cell should include the song name (bold) and artist name (subtle).
        - Plays column (aligned right).
        - Duration column (aligned right).
        - Actions column: Like button, "..." menu.
3.  **Sidebar Components**:
    - **"About this Album"**: A panel with a short description and more detailed metadata (label, exact release date).
    - **"More by [Artist]"**: A grid of small album cards with covers and titles, linking to their respective detail pages.

## Memorable Feature
- **"Hero Glass" Header**: The background of the top half of the page should be a zoomed-in, heavily blurred version of the album cover art, creating a color-matched atmosphere for every album.

## Output Path
- `c:\laragon\www\soundsphere\album_detail.php` (Update existing)
- `c:\laragon\www\soundsphere\css\album_detail.css` (Update existing)

## Technical Requirements
- Keep the existing PHP logic (`header.php`, `footer.php`, `musicplayer.php`, `API_BASE`, AJAX calls).
- Use CSS variables for colors to ensure consistency.
- Responsive design: Ensure it looks great on mobile (stacking columns, adjusting typography).
- Ensure integration with `window.setQueue()` for playing tracks.
- Use FontAwesome for icons.

## Image Needs
- Use high-quality placeholder images if real ones aren't available, but the code must correctly pull from the backend as per existing logic.
- Backend cover paths:
    - Auto-albums: `http://localhost:5000/images/song_covers/{filename}`
    - Regular albums: `http://localhost:5000/images/album_cover_image/{filename}`
- Track thumbnails: `http://localhost:5000/images/song_covers/{filename}`
