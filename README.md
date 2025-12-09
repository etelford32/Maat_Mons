# Maat Mons Venus Volcano Simulation

An interactive 3D simulation of Maat Mons, the tallest volcano on Venus, using NASA Magellan mission data. Perfect for WordPress custom HTML blocks!

## Features

- **3D Interactive Visualization**: Explore Maat Mons in 3D with mouse controls
- **Volcanic Eruption**: Watch lava slowly ooze and flow from the crater down the slopes
- **NASA Data Integration**: Based on real NASA Magellan spacecraft radar mapping data
- **Venus Atmosphere**: Includes atmospheric glow and realistic Venus environment
- **Interactive Controls**: Trigger eruptions, auto-rotate, zoom, and manual camera controls
- **Educational Information**: Displays key facts about Maat Mons and Venus
- **Responsive Design**: Works on desktop and mobile devices

## Quick Facts (NASA Data)

- **Height**: 8 km (5 miles) above Venus mean radius
- **Location**: 0.5°N, 194.6°E on Venus
- **Type**: Shield Volcano
- **Base Diameter**: ~400 km
- **Surface Temperature**: 462°C (864°F)
- **Discovered**: NASA Magellan Mission (1990-1994)

## How to Use in WordPress

### Method 1: Custom HTML Block (Recommended)

1. **Upload the HTML file to your WordPress site**:
   - Go to WordPress Media Library
   - Upload `maat-mons-simulation.html`
   - Copy the file URL

2. **Create a new page or post**:
   - Add a **Custom HTML** block
   - Paste this code:

```html
<iframe
    src="YOUR_FILE_URL_HERE/maat-mons-simulation.html"
    width="100%"
    height="800px"
    frameborder="0"
    style="border: none; max-width: 100%;">
</iframe>
```

3. Replace `YOUR_FILE_URL_HERE` with the actual URL from step 1

### Method 2: Full Page Embed

1. **Install "Insert Headers and Footers" plugin** or use your theme's custom page template

2. **Create a new page** with a full-width template

3. **Paste the entire HTML content** from `maat-mons-simulation.html` into the Custom HTML block

### Method 3: Shortcode (Advanced)

Add this to your theme's `functions.php`:

```php
function maat_mons_simulation_shortcode() {
    $file_url = 'YOUR_FILE_URL_HERE/maat-mons-simulation.html';
    return '<iframe src="' . $file_url . '" width="100%" height="800px" frameborder="0" style="border: none;"></iframe>';
}
add_shortcode('maat_mons', 'maat_mons_simulation_shortcode');
```

Then use `[maat_mons]` anywhere in your content.

## Controls

- **Start Eruption Button**: Trigger volcanic eruption with flowing lava
- **Mouse Drag**: Rotate the volcano
- **Mouse Wheel**: Zoom in/out
- **Auto Rotate Button**: Start/stop automatic rotation
- **Zoom Buttons**: Precise zoom control
- **Reset Button**: Return to default view

## Eruption Features

When you click "Start Eruption", you'll see:
- **Bubbling Lava Pool**: Churning molten lava in the crater with pulsing glow
- **Lava Particles**: Hot lava chunks erupting from the summit
- **Flowing Lava Streams**: 8 streams of lava slowly oozing down the slopes
- **Realistic Physics**: Lava particles follow gravity and cool as they fall
- **Emissive Glow**: Bright orange-red lava illuminates the volcano

## Technical Details

### Technologies Used
- **Three.js**: 3D graphics rendering
- **WebGL**: Hardware-accelerated 3D graphics
- **Vanilla JavaScript**: No dependencies beyond Three.js

### Browser Compatibility
- Chrome/Edge (recommended)
- Firefox
- Safari 14+
- Mobile browsers (iOS Safari, Chrome Mobile)

### Performance
- Optimized for 60 FPS on modern devices
- 128x128 terrain detail mesh
- Efficient shader-based atmosphere

## Customization

### Change Colors

Edit the CSS variables in the HTML file:

```css
/* Main accent color (currently orange) */
border: 2px solid #ff6b35;

/* Volcano surface colors */
const peakColor = new THREE.Color(0xd2691e);
```

### Adjust Volcano Height

Find the `createVolcano()` function:

```javascript
// Increase this value for taller volcano
height = (35 - distance) * 0.3; // Change 0.3 to higher value
```

### Camera Position

In the `init()` function:

```javascript
camera.position.set(0, 15, 40); // Adjust X, Y, Z values
```

## NASA Data Sources

This simulation is based on data from:
- **NASA Magellan Mission** (1990-1994)
- Synthetic Aperture Radar (SAR) mapping
- NASA/JPL Planetary Data System

### About Maat Mons

Maat Mons is named after the Egyptian goddess of truth and justice. It's the tallest volcano on Venus and one of the most prominent features on the planet's surface. The volcano was mapped in detail by NASA's Magellan spacecraft, which used radar to penetrate Venus's thick atmosphere.

## License

This simulation uses NASA public domain data. Feel free to modify and use for educational purposes.

## Credits

- **Data**: NASA/JPL Magellan Mission
- **3D Rendering**: Three.js (r128)
- **Concept**: Educational astronomy visualization

## Troubleshooting

### Iframe not showing?
- Check that the file URL is correct and accessible
- Ensure your WordPress theme allows iframes
- Try the full page embed method instead

### Performance issues?
- Close other browser tabs
- Use a modern browser (Chrome/Edge recommended)
- Reduce the detail value in `createVolcano()` from 128 to 64

### Not responsive on mobile?
Add this to the iframe:
```html
style="width: 100%; height: 600px; max-width: 100%;"
```

## Future Enhancements

Potential additions:
- VR support for immersive viewing
- Multiple viewing angles/presets
- Animated lava flows
- Comparison with Earth volcanoes
- Time-based day/night cycle

## Support

For issues or questions, please open an issue in this repository.

---

**Explore Venus from Earth! 🌋**
