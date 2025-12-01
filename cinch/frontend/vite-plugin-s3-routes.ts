import { readFileSync, writeFileSync, mkdirSync, existsSync } from 'fs';
import { join } from 'path';
import type { Plugin } from 'vite';

/**
 * Vite plugin to generate route HTML files for S3 static hosting
 * This creates a copy of index.html for each route so S3 can serve them directly
 * 
 * Routes are automatically extracted from src/router/index.ts
 */
export function s3RoutesPlugin(): Plugin {
  return {
    name: 's3-routes',
    apply: 'build',
    closeBundle() {
      const distPath = join(process.cwd(), 'dist');
      const indexPath = join(distPath, 'index.html');

      if (!existsSync(indexPath)) {
        console.warn('index.html not found in dist folder');
        return;
      }

      // Extract routes from router file
      const routerPath = join(process.cwd(), 'src', 'router', 'index.ts');
      let routes: string[] = ['/checkout']; // Default fallback

      if (existsSync(routerPath)) {
        try {
          const routerContent = readFileSync(routerPath, 'utf-8');
          // Extract route paths from the routes array
          const routeMatches = routerContent.match(/path:\s*["']([^"']+)["']/g);
          if (routeMatches) {
            routes = routeMatches
              .map(match => match.match(/["']([^"']+)["']/)?.[1])
              .filter((path): path is string => path !== undefined && path !== '/')
              .map(path => path.startsWith('/') ? path : `/${path}`);
          }
        } catch (error) {
          console.warn('Could not parse router file, using default routes:', error);
        }
      }

      const indexContent = readFileSync(indexPath, 'utf-8');

      routes.forEach((route) => {
        // Remove leading slash and create directory structure
        const routePath = route.replace(/^\//, '');
        if (!routePath) return; // Skip root route
        
        const routeDir = join(distPath, routePath);
        
        // Create directory if it doesn't exist
        if (!existsSync(routeDir)) {
          mkdirSync(routeDir, { recursive: true });
        }

        // Write index.html in the route directory
        const routeIndexPath = join(routeDir, 'index.html');
        writeFileSync(routeIndexPath, indexContent, 'utf-8');
        console.log(`✓ Generated route file: ${routePath}/index.html`);
      });

      console.log(`✓ Generated ${routes.length} route file(s) for S3 deployment`);
    },
  };
}

