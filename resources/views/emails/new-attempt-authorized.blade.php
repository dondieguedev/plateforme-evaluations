<x-mail::message>
# Nouvelle tentative autorisée

Bonjour **{{ $student->name }}**,

**{{ $authorizedByName }}** vous autorise à effectuer une nouvelle tentative pour l'évaluation **{{ $quiz->title }}**.

@if($attemptNumber > 1)
Il s'agira de votre **tentative n° {{ $attemptNumber }}**.
@endif

<x-mail::button :url="$quizUrl" color="primary">
Accéder à l'évaluation
</x-mail::button>

@if($quiz->starts_at)
**Créneau disponible :** {{ $quiz->starts_at->format('d/m/Y H:i') }} - {{ $quiz->ends_at?->format('d/m/Y H:i') ?? 'sans limite' }}
@endif

Cordialement,
**L'équipe EvalPro**
</x-mail::message>
