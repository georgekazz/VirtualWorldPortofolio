@extends('layouts.app')
@section('title', 'Η ομάδα μας | AR_edutainment')

@push('head')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@endpush

@section('content')
<h1 class="text-3xl sm:text-4xl font-bold text-center text-purple-400 mb-10">Η Ομάδα μας</h1>

<div class="grid gap-8 md:grid-cols-2 max-w-5xl mx-auto">
    <article class="flex flex-col items-center rounded-2xl border border-white/10 bg-slate-900/90 p-6 sm:p-8 text-center hover:border-purple-500 transition">
        <div class="rounded-full bg-gradient-to-br from-purple-400 to-fuchsia-600 p-1 shadow-lg shadow-purple-700/50">
            <img src="{{ asset('img/keramopoulos-img.jpg') }}" alt="Κεραμόπουλος Ευκλείδης" class="w-36 h-36 rounded-full object-cover">
        </div>
        <h2 class="mt-5 text-xl sm:text-2xl font-semibold text-purple-300 break-words">Κεραμόπουλος Ευκλείδης</h2>
        <p class="mt-1 text-slate-400 font-medium">Καθηγητής ΔΙΠΑΕ</p>
        <div class="mt-5 mb-6 space-y-3 text-left text-sm leading-relaxed text-slate-300">
            <p>Ο Ευκλείδης Κεραμόπουλος είναι Καθηγητής στο Τμήμα Μηχανικών Πληροφορικής και Ηλεκτρονικών Συστημάτων του Διεθνούς Πανεπιστημίου Ελλάδος. Κάτοχος διδακτορικού διπλώματος από το University of WestMinster του Λονδίνου της Μεγάλης Βρετανίας.</p>
            <p>Είναι ο Διευθυντής του ερευνητικού εργαστηρίου «Διαχείρισης της Πληροφορίας & Μηχανικής Λογισμικού» του Τμήματος Μηχανικών Πληροφορικής και Ηλεκτρονικών Συστημάτων του Διεθνούς Πανεπιστημίου Ελλάδος και μέλος του ερευνητικού εργαστηρίου «Τεχνολογίας Λογισμικού και Δεδομένων» του Τμήματος Εφαρμοσμένης Πληροφορικής του Πανεπιστημίου Μακεδονίας. Τα ερευνητικά του ενδιαφέροντα εστιάζονται στο χώρο της Επικοινωνίας Ανθρώπου Υπολογιστή, των Βάσεων Δεδομένων και του Διαδικτύου.</p>
            <p>Τα διδακτικά του αντικείμενα εστιάζονται στα μαθήματα «Αλληλεπίδραση Ανθρώπου Μηχανής», «Τεχνολογία Βάσεων Δεδομένων», «Προηγμένα Θέματα Αλληλεπίδρασης Ανθρώπου Μηχανής» και «Σημασιολογικός Ιστός».</p>
        </div>
        <div class="mt-auto flex gap-3">
            <a href="https://sites.google.com/view/euclid-keramopoulos/home" target="_blank" rel="noopener noreferrer" aria-label="Ιστοσελίδα" title="Ιστοσελίδα" class="grid place-items-center w-11 h-11 rounded-full bg-white/5 hover:bg-purple-600 transition">
                <i class="fas fa-globe text-lg" aria-hidden="true"></i>
            </a>
            <a href="mailto:euclid@ihu.gr" aria-label="Email" title="Email" class="grid place-items-center w-11 h-11 rounded-full bg-white/5 hover:bg-purple-600 transition">
                <i class="fas fa-envelope text-lg" aria-hidden="true"></i>
            </a>
        </div>
    </article>
    <article class="flex flex-col items-center rounded-2xl border border-white/10 bg-slate-900/90 p-6 sm:p-8 text-center hover:border-purple-500 transition">
        <div class="rounded-full bg-gradient-to-br from-purple-400 to-fuchsia-600 p-1 shadow-lg shadow-purple-700/50">
            <img src="{{ asset('img/kazlaris.png') }}" alt="Καζλάρης Γεώργιος-Χριστόφορος" class="w-36 h-36 rounded-full object-cover">
        </div>
        <h2 class="mt-5 text-xl sm:text-2xl font-semibold text-purple-300 break-words">Καζλάρης Γεώργιος-Χριστόφορος</h2>
        <p class="mt-1 text-slate-400 font-medium">Υπ. Διδάκτωρ ΔΙΠΑΕ</p>
        <div class="mt-5 mb-6 space-y-3 text-left text-sm leading-relaxed text-slate-300">
            <p>Ο Γεώργιος-Χριστόφορος Καζλάρης ολοκλήρωσε τις σπουδές του στο Τμήμα Μηχανικών Πληροφορικής και Ηλεκτρονικών Συστημάτων του Διεθνούς Πανεπιστημίου της Ελλάδος στη Θεσσαλονίκη. Η διπλωματική του εργασία επικεντρώθηκε στην ανάπτυξη εκπαιδευτικών εφαρμογών Android για μαθητές πρωτοβάθμιας εκπαίδευσης, αξιοποιώντας την τεχνολογία της επαυξημένης πραγματικότητας, και οδήγησε σε σημαντικές επιστημονικές δημοσιεύσεις στον τομέα αυτό.</p>
            <p>Εργάζεται ως ερευνητής και προγραμματιστής, με εμπειρία σε διάφορες γλώσσες προγραμματισμού, όπως Java, C# και Kotlin. Συμμετέχει ενεργά σε ερευνητικά έργα σε συνεργασία με το Open Knowledge Foundation Greece. Παράλληλα, εκπονεί διδακτορική διατριβή, με ερευνητικό αντικείμενο τις εκπαιδευτικές εφαρμογές για συνεργατική μάθηση μέσω επαυξημένης πραγματικότητας, αποδεικνύοντας τη δέσμευσή του για την προώθηση της καινοτομίας στον συγκεκριμένο επιστημονικό τομέα.</p>
        </div>
        <div class="mt-auto flex gap-3">
            <a href="https://github.com/georgekazz" target="_blank" rel="noopener noreferrer" aria-label="GitHub" title="GitHub" class="grid place-items-center w-11 h-11 rounded-full bg-white/5 hover:bg-purple-600 transition">
                <i class="fab fa-github text-lg" aria-hidden="true"></i>
            </a>
            <a href="https://www.linkedin.com/in/george-christoforos-kazlaris/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" title="LinkedIn" class="grid place-items-center w-11 h-11 rounded-full bg-white/5 hover:bg-purple-600 transition">
                <i class="fab fa-linkedin text-lg" aria-hidden="true"></i>
            </a>
            <a href="mailto:grkazz98@gmail.com" aria-label="Email" title="Email" class="grid place-items-center w-11 h-11 rounded-full bg-white/5 hover:bg-purple-600 transition">
                <i class="fas fa-envelope text-lg" aria-hidden="true"></i>
            </a>
        </div>
    </article>
</div>
@endsection
