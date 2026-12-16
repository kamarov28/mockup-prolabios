<!-- 2. Authorized Principals — boxed ticker -->
<section class="nb-principals">
  <div class="nb-principals-header text-center">
    <span class="nb-principals-text">{{ __('Prinsipal Resmi & Mitra Merek') }}</span>
  </div>

      @php
        $activePrincipals = \Illuminate\Support\Facades\Cache::remember('active_principals_v5', 600, function () {
            $items = [];
            try {
                $items = \App\Models\Principal::online()
                    ->orderBy('name')
                    ->get(['id', 'name', 'logo', 'status'])
                    ->map(fn ($p) => $p->toArray())
                    ->all();
            } catch (\Throwable $e) {
                $items = [];
            }

            if (empty($items)) {
                return [
                    ['name' => 'Liofilchem', 'logo' => '/images/vendor/liofilchem.png'],
                    ['name' => 'Bioendo', 'logo' => '/images/vendor/Bioendo-labs.png'],
                    ['name' => 'Terragene', 'logo' => '/images/vendor/terragene.png'],
                    ['name' => 'Diamidex', 'logo' => '/images/vendor/diamidex.png'],
                    ['name' => 'Biotool', 'logo' => '/images/vendor/biotool.png'],
                    ['name' => 'BNF Korea', 'logo' => '/images/vendor/bnf_korea.png'],
                    ['name' => 'Solus Scientific', 'logo' => '/images/vendor/solus_scientific.png'],
                    ['name' => 'Meizheng', 'logo' => '/images/vendor/meizheng.png'],
                    ['name' => 'Leadfluid', 'logo' => '/images/vendor/leadfluid.png'],
                    ['name' => 'IFM', 'logo' => '/images/vendor/ifm.png'],
                    ['name' => 'KSL Pulse', 'logo' => '/images/vendor/ksl_pulse.png'],
                    ['name' => 'Ratel', 'logo' => '/images/vendor/ratel.png'],
                    ['name' => 'Vecverse', 'logo' => '/images/vendor/vecverse.png'],
                    ['name' => 'Vision Med', 'logo' => '/images/vendor/vision_med.png'],
                    ['name' => 'Lumeley', 'logo' => '/images/vendor/lumeley.png'],
                ];
            }

            foreach ($items as &$pr) {
                if (! empty($pr['logo']) && ! file_exists(public_path(ltrim($pr['logo'], '/')))) {
                    if (str_contains(strtolower($pr['name']), 'bioendo') && file_exists(public_path('images/vendor/Bioendo-labs.png'))) {
                        $pr['logo'] = '/images/vendor/Bioendo-labs.png';
                    } else {
                        $pr['logo'] = '';
                    }
                }
            }

            return $items;
        });

        // Agar marquee selalu padat dan animasi loop -50% berjalan mulus tanpa celah kosong,
        // lipat gandakan daftar prinsipal hingga minimal terisi 12 item.
        $displayPrincipals = $activePrincipals;
        if (!empty($displayPrincipals)) {
            while (count($displayPrincipals) < 12) {
                $displayPrincipals = array_merge($displayPrincipals, $activePrincipals);
            }
        }
      @endphp

      @if(!empty($displayPrincipals))
        <div class="marquee-container nb-principals-track">
          <div class="marquee-content">
            @foreach($displayPrincipals as $pr)
              <div class="marquee-logo-box nb-logo-cell">
                <img src="{{ !empty($pr['logo']) ? asset($pr['logo']) : asset('images/placeholder.svg') }}" alt="{{ $pr['name'] }} — Logo prinsipal resmi" loading="eager" decoding="async">
              </div>
            @endforeach
            @foreach($displayPrincipals as $pr)
              <div class="marquee-logo-box nb-logo-cell">
                <img src="{{ !empty($pr['logo']) ? asset($pr['logo']) : asset('images/placeholder.svg') }}" alt="{{ $pr['name'] }} — Logo prinsipal resmi" loading="eager" decoding="async">
              </div>
            @endforeach
          </div>
        </div>
      @endif
</section>
