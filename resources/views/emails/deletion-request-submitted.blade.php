Fameal に削除依頼が届きました。

依頼ID: {{ $deletionRequest->id }}
ユーザー: {{ $deletionRequest->user?->name ?? '不明' }} <{{ $deletionRequest->user?->email ?? 'メール不明' }}>
対象: {{ $targetLabel }}
理由:
{{ $deletionRequest->reason }}

管理画面: {{ url('/admin/dashboard') }}