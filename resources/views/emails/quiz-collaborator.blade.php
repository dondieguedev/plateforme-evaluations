<x-mail::message>
# Invitation comme surveillant

Bonjour,

**{{ $inviterName }}** vous invite à surveiller l'évaluation **{{ $quiz->title }}** sur la plateforme **EvalPro**.

En tant que surveillant, vous aurez accès à :
- La liste de tous les participants
- Les enregistrements vidéo en temps réel
- La correction et la notation des copies
- La gestion des invitations

@if($quiz->starts_at)
**Créneau de passage :** {{ $quiz->starts_at->format('d/m/Y H:i') }} - {{ $quiz->ends_at?->format('d/m/Y H:i') ?? 'sans limite' }}
@endif

<x-mail::button :url="$loginUrl" color="primary">
Accepter et accéder à l'évaluation
</x-mail::button>

Si vous ne reconnaissez pas cet email, vous pouvez l'ignorer.

Cordialement,
**L'équipe EvalPro**
</x-mail::message>
