<x-mail::message>
# Invitation à une évaluation

Bonjour,

Vous avez été invité(e) à passer l'évaluation **{{ $quiz->title }}** sur la plateforme **EvalPro**.

@if($quiz->description)
> {{ $quiz->description }}
@endif

**Durée :** {{ $quiz->duration }} minutes

---

Pour accéder à cette évaluation, connectez-vous avec votre compte Google en utilisant l'adresse email sur laquelle vous avez reçu ce message.

<x-mail::button :url="$loginUrl" color="primary">
Se connecter et passer l'évaluation
</x-mail::button>

Si vous ne reconnaissez pas cet email, vous pouvez ignorer ce message.

Cordialement,  
**L'équipe EvalPro**

---
<small>Cette invitation est personnelle et ne peut pas être transférée.</small>
</x-mail::message>
