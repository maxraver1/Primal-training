# PRIMAL // ARCHITECTURAL TRAINING

This is the code for **Primal Training**—built with Laravel 11 and a custom "Architectural Brutalist" design system. It’s built for coaches who need to manage real athletes and custom training protocols without the fluff.

## THE CORE STUFF

### 1. The Program Forge
A custom builder where coaches can create training plans from scratch.
*   **Mass Deployment:** Send a program to multiple athletes at once.
*   **Live Updates:** Sync changes to an active program instantly across all assigned users.
*   **Rankings:** Programs are sorted by `RECRUIT`, `OPERATIVE`, or `ELITE`.

### 2. Athlete Intel
Everything a coach needs to see how their trainees are doing.
*   **War Logs:** Full history of every workout completed.
*   **PBs:** Automatic tracking of Personal Bests (max weight) for every lift.

### 3. Public War Cards
Every athlete gets a sharable, digital "ID card" that shows their stats, current program, and PBs. It’s designed to look like a physical asset.

### 4. Zero-Readiness States
No more generic "no data" screens. If an athlete doesn't have a plan, the dashboard hits them with a high-contrast industrial warning to get them into their initiation.

### 5. Mobile Navigation
A custom "shutter" menu designed for mobile that uses full-screen overlays and tactical status markers.

---

## DESIGN VIBE
The UI follows a strict "Brutalist" style:
*   **Colors:** Elite Blue (`#7E99FF`), Ice Blue (`#F0F4FF`), and deep industrial blacks.
*   **Layout:** Clinical, heavy borders, and high-impact typography.
*   **Feel:** Everything is animated with a rhythmic "mechanical" reveal.

---

## GETTING STARTED

1.  **Clone & Install:**
    ```bash
    git clone https://github.com/your-repo/primal-training.git
    composer install
    npm install
    ```

2.  **Environment:**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

3.  **Database:**
    ```bash
    php artisan migrate
    ```

4.  **Run:**
    ```bash
    php artisan serve
    npm run dev
    ```

## SECURITY
Built with Laravel's core security. We added custom middleware to handle the coach/trainee split and ensured that coaches can only touch the programs they actually own.
