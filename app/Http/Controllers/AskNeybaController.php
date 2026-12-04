<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\RateLimiter;
use App\Models\AskNeybaConversation;
use App\Services\AskNeybaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AskNeybaController extends Controller
{
    public function ask(Request $request, AskNeybaService $assistant)
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'min:2', 'max:1000'],
            'conversation_id' => ['nullable', 'integer'],
        ]);

        $user = $request->user();

        $conversation = null;

        if (!empty($validated['conversation_id'])) {
            $conversation = $user->askNeybaConversations()
                ->findOrFail($validated['conversation_id']);
        }


        // DAILY AI USAGE LIMIT: 10 QUESTIONS PER USER.
        $activeNeighbourhoodId = $conversation?->neighbourhood_id
            ?? session('neyba_neighbourhood_id');

        $requiresAI = $assistant->requiresAI(
            $validated['question'],
            $activeNeighbourhoodId
        );

        $dailyLimitKey = 'ask-neyba-daily:' . $user->id;

        if ($requiresAI) {

            if (RateLimiter::tooManyAttempts($dailyLimitKey, 10)) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have reached your daily AI question limit of 10. Please try again tomorrow.',
                    'remaining' => 0,
                ], 429);
            }

            // Count this AI request until midnight.
            $secondsUntilMidnight = max(
                1,
                now()->endOfDay()->timestamp - now()->timestamp
            );

            RateLimiter::hit(
                $dailyLimitKey,
                $secondsUntilMidnight
            );
        }


        // Create the conversation and save the user's message.
        $conversation = DB::transaction(function () use ($validated, $user, $conversation) {
            if (!$conversation) {
                $conversation = $user->askNeybaConversations()->create([
                    'neighbourhood_id' => session('neyba_neighbourhood_id'),
                    'title' => Str::limit($validated['question'], 60),
                    'last_message_at' => now(),
                ]);
            }

            $conversation->messages()->create([
                'role' => 'user',
                'content' => $validated['question'],
            ]);

            return $conversation;
        });

        // Retrieve recent conversation history.
        $history = $conversation->messages()
            ->latest('id')
            ->take(10)
            ->get()
            ->reverse()
            ->map(fn($message) => [
                'role' => $message->role,
                'content' => $message->content,
            ])
            ->values()
            ->all();

        // Generate the AI response outside the database transaction.
        $result = $assistant->answer(
            $validated['question'],
            $conversation->neighbourhood_id,
            $history
        );

        $answer = $result['answer'];

        // Save the assistant response.
        DB::transaction(function () use ($conversation, $answer, $result) {
            $conversation->messages()->create([
                'role' => 'assistant',
                'content' => $answer,
                'metadata' => [
                    'neighbourhood' => $result['neighbourhood'] ?? null,
                    'category' => $result['category'] ?? null,
                    'reports' => $result['reports'] ?? [],
                ],
            ]);

            $conversation->update([
                'last_message_at' => now(),
            ]);
        });

        return response()->json([
            'success' => true,
            'conversation_id' => $conversation->id,
            'question' => $validated['question'],
            'answer' => $answer,
            'data' => [
                'neighbourhood' => $result['neighbourhood'] ?? null,
                'category' => $result['category'] ?? null,
                'reports' => $result['reports'] ?? [],
            ],
        ]);
    }

    public function history(Request $request)
    {
        $conversations = $request->user()
            ->askNeybaConversations()
            ->with('neighbourhood')
            ->withCount('messages')
            ->latest('last_message_at')
            ->get();

        return response()->json([
            'success' => true,
            'conversations' => $conversations,
        ]);
    }

    public function storeConversation(Request $request)
    {
        $conversation = $request->user()
            ->askNeybaConversations()
            ->create([
                'neighbourhood_id' => session('neyba_neighbourhood_id'),
                'title' => 'New Conversation',
            ]);

        return response()->json([
            'success' => true,
            'conversation' => $conversation,
        ], 201);
    }

    public function showConversation(Request $request, $conversation)
    {
        $conversation = $request->user()
            ->askNeybaConversations()
            ->with('messages')
            ->findOrFail($conversation);

        return response()->json([
            'success' => true,
            'conversation' => $conversation,
        ]);
    }

    public function destroyConversation(Request $request, $conversation)
    {
        $conversation = $request->user()
            ->askNeybaConversations()
            ->findOrFail($conversation);

        $conversation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Conversation deleted successfully.',
        ]);
    }
}
