<?php

declare(strict_types=1);

namespace SoleEngineWP;

if (!defined("ABSPATH")) {
    exit;
}

require_once __DIR__ . "/contracts.php";

                               
                                                                                    


                                                                             
                              
                                                                             
                                                                               
interface Engine_ErrorTtlResolverInterface {
    public function getTtlForError(string $errorCode): int;
}

                                                                  
interface Engine_InitialUnknownInterface extends Indexing_InitialStatusInterface {}

                                              
interface Engine_JobTicketInterface extends \SoleEngineJobTicketInterface {}

                                                  
interface Engine_ReplyStringInterface extends \SoleEngineReplyStringInterface {}
                                                                                                



                                                                             
         
                                                                             
  
         


                                                                             
        
                                                                             
  
         


                                                                             
          
                                                                             
                                                                    
                                                                             
                                                                             
final class Engine_ErrorTtlResolver implements Engine_ErrorTtlResolverInterface {
    private const TTL_NONE = 0;
    private const TTL_INSTANT = 1;
    private const TTL_VERY_SHORT = 10;
    private const TTL_MEDIUM = 60;
    private const TTL_STANDARD = 180;
    private const TTL_LONG = 900;

    public function getTtlForError(string $errorCode): int {
                                                                              
                                                                                
                                                                              
                                                                            
                                         
        return match ($errorCode) {
                                                                               
                                                                            
                                                                           
            "user_key_invalid", "account_disabled" => self::TTL_NONE,
                                                                     
            'site_purging', 'caller_blocked', 'semantic_disabled',
            'invalid_time_limit', 'timed_transport_unavailable' => self::TTL_NONE,
            "network_error" => self::TTL_INSTANT,
                                                                        
            "rate_limited", "provider_unavailable" => self::TTL_VERY_SHORT,
            "provider_error", "engine_internal" => self::TTL_MEDIUM,
                                                                               
                                                                            
                                                                              
                              
            "quota_exceeded", "config_missing", "invalid_payload",
            "index_invalid", "job_not_found", "api_response_invalid" => self::TTL_STANDARD,
            "task_unsupported" => self::TTL_LONG,
                                                                            
                                                                            
                                                                       
                                      
            default => self::TTL_STANDARD,
        };
    }
}

                                                                       
                                                                       
                                                                        
final class Engine_JobTicket implements Engine_JobTicketInterface {
    private bool $wasAccepted;
    private ?string $jobId;
    private ?string $error;

    private function __construct(bool $wasAccepted, ?string $jobId, ?string $error) {
        $this->wasAccepted = $wasAccepted;
        $this->jobId = $jobId;
        $this->error = $error;
    }

    public static function accepted(string $jobId): self {
        return new self(true, $jobId, null);
    }

    public static function rejected(string $error): self {
        return new self(false, null, $error);
    }

    public function wasAccepted(): bool {
        return $this->wasAccepted;
    }

    public function getJobId(): ?string {
        return $this->jobId;
    }

    public function getError(): ?string {
        return $this->error;
    }
}

final class Engine_Llm implements Engine_LlmInterface {
    private const ERROR_CONFIG_MISSING = "config_missing";
    private const ERROR_PROVIDER = "provider_error";
    private const TTL_PENDING_SECONDS = 120;
    private const TTL_SUCCESS_SECONDS = 86400;
                                                                               
                                                                               
                                                                                 
                                                                               
                                                                            
                                                         
                                                                       
                                                                            
                                                                             
                                                                             
                                                                             
                                                                      
                                                                              
                                                                 
                                                                               
                                                                         
    private const TTL_DEDUP_SECONDS = 86400;

    private Cache_StoreInterface $cacheStore;
    private Config_StoreInterface $configStore;
    private Engine_SiteIdResolverInterface $siteIdResolver;
    private Engine_ErrorTtlResolverInterface $ttlResolver;
    private Engine_TransportInterface $transport;
                                                                              
                                                             
    private Diagnostics_StoreInterface $diagnostics;

    public function __construct(
        Cache_StoreInterface $cacheStore,
        Config_StoreInterface $configStore,
        Http_ClientInterface $httpClient,
        Diagnostics_StoreInterface $diagnostics
    ) {
        $this->cacheStore = $cacheStore;
        $this->configStore = $configStore;
        $this->siteIdResolver = new Engine_SiteIdResolver();
        $this->ttlResolver = new Engine_ErrorTtlResolver();
        $this->transport = new Engine_Transport($httpClient, $configStore, $diagnostics);
        $this->diagnostics = $diagnostics;
    }

    public function submit(string $callerId, string $taskName, string $mainPayload, ?array $options = null): \SoleEngineJobTicketInterface {
        if ($this->configStore->isCallerBlocked($callerId)) {
            $this->transport->recordError("caller_blocked", "submit: blocked; caller: " . $callerId);
            return Engine_JobTicket::rejected("caller_blocked");
        }
        $endpoint = $this->configStore->getEndpoint();
        $userKey = $this->configStore->getUserKey();
        if ($endpoint === null || $userKey === null) {
            $this->transport->recordError(self::ERROR_CONFIG_MISSING, "submit: endpoint or user key not configured; caller: " . $callerId);
            return Engine_JobTicket::rejected(self::ERROR_CONFIG_MISSING);
        }
        $siteId = $this->siteIdResolver->resolve($this->transport->readHomeUrl());
        $hash = $this->transport->buildHash($taskName, $mainPayload, $options, $siteId, $userKey, $endpoint);
        $submitError = $this->cacheStore->getSubmitErrorForHash($hash);
        if ($submitError !== null) {
            return Engine_JobTicket::rejected($submitError);
        }
        $cachedJobId = $this->cacheStore->getJobIdForHash($hash);
        if ($cachedJobId !== null) {
            return Engine_JobTicket::accepted($cachedJobId);
        }
        $payload = [
            "user_key" => $userKey,
            "site_id" => $siteId,
            "task" => $taskName,
            "payload" => $mainPayload,
            "options" => $options,
            "requester" => $callerId
        ];
        $response = $this->transport->sendRequest($endpoint . "/v1/tasks/submit", $payload);
        $decoded = $response["result"];
        if ($decoded === null) {
            $error = $response["error"] ?? Engine_TransportInterface::ERROR_API_INVALID;
            $detail = $response["detail"] ?? "";
            $this->transport->recordError($error, "submit: failed for task " . $taskName . "; caller: " . $callerId . ($detail !== "" ? "; detail: " . $detail : ""));
            $ttl = $this->ttlResolver->getTtlForError($error);
            if ($ttl > 0) {
                $this->cacheStore->setSubmitErrorForHash($hash, $error, $ttl);
            }
            return Engine_JobTicket::rejected($error);
        }
        if (empty($decoded["was_accepted"])) {
            $errorCode = $this->transport->readErrorCode($decoded) ?? Engine_TransportInterface::ERROR_API_INVALID;
            $this->transport->recordError($errorCode, $this->transport->buildErrorContext("submit: rejected for task " . $taskName, $decoded) . "; caller: " . $callerId);
            $ttl = $this->ttlResolver->getTtlForError($errorCode);
            if ($ttl > 0) {
                $this->cacheStore->setSubmitErrorForHash($hash, $errorCode, $ttl);
            }
            return Engine_JobTicket::rejected($errorCode);
        }
        $jobId = isset($decoded["job_id"]) && \is_string($decoded["job_id"]) ? $decoded["job_id"] : null;
        if ($jobId === null || $jobId === "") {
            $this->transport->recordError(Engine_TransportInterface::ERROR_API_INVALID, "submit: response accepted but job_id missing for task " . $taskName . "; caller: " . $callerId);
            $ttl = $this->ttlResolver->getTtlForError(Engine_TransportInterface::ERROR_API_INVALID);
            if ($ttl > 0) {
                $this->cacheStore->setSubmitErrorForHash($hash, Engine_TransportInterface::ERROR_API_INVALID, $ttl);
            }
            return Engine_JobTicket::rejected(Engine_TransportInterface::ERROR_API_INVALID);
        }
        $this->cacheStore->setJobIdForHash($hash, $jobId, self::TTL_PENDING_SECONDS);
        $this->cacheStore->setHashForJobId($jobId, $hash, self::TTL_PENDING_SECONDS);
        $rawCredits = $decoded["usage"]["credits_total"] ?? null;
        $creditsTotal = \is_numeric($rawCredits) ? (float) $rawCredits : 0.0;
        if ($creditsTotal > 0) {
            $this->diagnostics->recordCallerCredits($callerId, $creditsTotal);
        }
        $this->transport->recordSuccess();
        return Engine_JobTicket::accepted($jobId);
    }

    public function getResult(string $jobId): \SoleEngineReplyStringInterface {
        $endpoint = $this->configStore->getEndpoint();
        $userKey = $this->configStore->getUserKey();
        if ($endpoint === null || $userKey === null) {
            $this->transport->recordError(self::ERROR_CONFIG_MISSING, "poll: endpoint or user key not configured");
            return Engine_ReplyString::failed(self::ERROR_CONFIG_MISSING);
        }
        $cachedReply = $this->cacheStore->getReplyForJob($jobId);
        if (\is_array($cachedReply)) {
                                                                           
                                                                            
                                                                      
                                                                          
                                                                    
                                                                       
                                                                       
                                                                         
                                                                        
                                                             
            $cachedSuccess = isset($cachedReply["success"]) && $cachedReply["success"] === true;
            $cachedType = isset($cachedReply["reply_type"]) && \is_string($cachedReply["reply_type"]) ? $cachedReply["reply_type"] : "";
            if (!($cachedSuccess && $cachedType === "semantic_search")) {
                return $this->replyFromCache($cachedReply);
            }
        }
        $hash = $this->cacheStore->getHashForJobId($jobId);
        $siteId = $this->siteIdResolver->resolve($this->transport->readHomeUrl());
        $payload = [
            "user_key" => $userKey,
            "site_id" => $siteId,
            "job_id" => $jobId
        ];
        $response = $this->transport->sendRequest($endpoint . "/v1/tasks/result", $payload);
        $decoded = $response["result"];
        if ($decoded === null) {
            $error = $response["error"] ?? Engine_TransportInterface::ERROR_API_INVALID;
            $detail = $response["detail"] ?? "";
                                                                                    
                                                                              
            $contextDetail = $detail !== "" ? "; detail: " . $detail : "; no response detail captured";
            $this->transport->recordError($error, "poll: failed" . $contextDetail);
            $ttl = $this->ttlResolver->getTtlForError($error);
            if ($ttl > 0) {
                $this->cacheStore->setReplyForJob(
                    $jobId,
                    $this->buildCacheReply(false, null, null, $error),
                    $ttl
                );
            }
            return Engine_ReplyString::failed($error);
        }
        if (empty($decoded["was_accepted"])) {
            $errorCode = $this->transport->readErrorCode($decoded) ?? Engine_TransportInterface::ERROR_API_INVALID;
            $this->transport->recordError($errorCode, $this->transport->buildErrorContext("poll: was_accepted false or missing", $decoded));
            $ttl = $this->ttlResolver->getTtlForError($errorCode);
            if ($ttl > 0) {
                $this->cacheStore->setReplyForJob(
                    $jobId,
                    $this->buildCacheReply(false, null, null, $errorCode),
                    $ttl
                );
            }
            return Engine_ReplyString::failed($errorCode);
        }
        $state = isset($decoded["state"]) && \is_string($decoded["state"]) ? $decoded["state"] : "";
        if ($state === "pending") {
            if ($hash !== null) {
                $this->cacheStore->setJobIdForHash($hash, $jobId, self::TTL_PENDING_SECONDS);
                $this->cacheStore->setHashForJobId($jobId, $hash, self::TTL_PENDING_SECONDS);
            }
            return Engine_ReplyString::pending();
        }
        if ($state === "completed") {
            $reply = isset($decoded["reply"]) && \is_array($decoded["reply"]) ? $decoded["reply"] : null;
            $text = $reply !== null && isset($reply["text"]) && \is_string($reply["text"]) ? $reply["text"] : null;
            if ($text === null) {
                $this->transport->recordError(
                    self::ERROR_PROVIDER,
                    $this->transport->buildErrorContext("poll: completed but reply.text missing", $decoded)
                );
                $ttl = $this->ttlResolver->getTtlForError(self::ERROR_PROVIDER);
                if ($ttl > 0) {
                    $this->cacheStore->setReplyForJob(
                        $jobId,
                        $this->buildCacheReply(false, null, null, self::ERROR_PROVIDER),
                        $ttl
                    );
                }
                                                                                  
                                                                          
                                                                     
                return Engine_ReplyString::failed(self::ERROR_PROVIDER);
            }
            $this->transport->recordSuccess();
            $this->cacheStore->setReplyForJob(
                $jobId,
                $this->buildCacheReply(true, "llm_text", $text, null),
                self::TTL_SUCCESS_SECONDS
            );
            if ($hash !== null) {
                $this->cacheStore->setJobIdForHash($hash, $jobId, self::TTL_DEDUP_SECONDS);
                $this->cacheStore->setHashForJobId($jobId, $hash, self::TTL_DEDUP_SECONDS);
            }
            return Engine_ReplyString::successful($text);
        }
        if ($state === "failed") {
            $errorCode = $this->transport->readErrorCode($decoded) ?? self::ERROR_PROVIDER;
            $this->transport->recordError($errorCode, $this->transport->buildErrorContext("poll: job failed", $decoded));
            $ttl = $this->ttlResolver->getTtlForError($errorCode);
            if ($ttl > 0) {
                $this->cacheStore->setReplyForJob(
                    $jobId,
                    $this->buildCacheReply(false, null, null, $errorCode),
                    $ttl
                );
            }
                                                                             
                                                                          
                                                                
            return Engine_ReplyString::failed($errorCode);
        }
        $this->transport->recordError(
            self::ERROR_PROVIDER,
            $this->transport->buildErrorContext("poll: unexpected state", $decoded)
        );
        $ttl = $this->ttlResolver->getTtlForError(self::ERROR_PROVIDER);
        if ($ttl > 0) {
            $this->cacheStore->setReplyForJob(
                $jobId,
                $this->buildCacheReply(false, null, null, self::ERROR_PROVIDER),
                $ttl
            );
        }
                                                                                 
        return Engine_ReplyString::failed(self::ERROR_PROVIDER);
    }

    private function buildCacheReply(
        bool $success,
        ?string $replyType,
        $replyValue,
        ?string $error
    ): array {
        return [
            "success" => $success,
            "reply_type" => $replyType,
            "reply_value" => $replyValue,
            "error" => $error
        ];
    }

    private function replyFromCache(array $cached): \SoleEngineReplyStringInterface {
        $success = isset($cached["success"]) ? (bool) $cached["success"] : false;
        $replyType = isset($cached["reply_type"]) && \is_string($cached["reply_type"]) ? $cached["reply_type"] : null;
        $replyValue = $cached["reply_value"] ?? null;
        $error = isset($cached["error"]) && \is_string($cached["error"]) ? $cached["error"] : null;
        if ($success) {
            if ($replyType === "llm_text" && \is_string($replyValue)) {
                return Engine_ReplyString::successful($replyValue);
            }
                                                                         
                                                                            
                                                                    
            $this->transport->recordError(
                self::ERROR_PROVIDER,
                "cache: llm success entry with unexpected shape (type=" . ($replyType ?? "null") . ", value=" . \gettype($replyValue) . ")"
            );
            return Engine_ReplyString::failed(self::ERROR_PROVIDER);
        }
        return Engine_ReplyString::failed($error ?? self::ERROR_PROVIDER);
    }

}

                                                                               
                                                                                
                                                                                
                                                                                 
                                                                                
                                                                         
                                                                
final class Engine_LlmSync implements Engine_LlmSyncInterface {
    private const ERROR_CONFIG_MISSING = "config_missing";
    private const ERROR_PROVIDER = "provider_error";

    private Config_StoreInterface $configStore;
    private Engine_SiteIdResolverInterface $siteIdResolver;
    private Engine_TransportInterface $transport;
                                                                                
    private Diagnostics_StoreInterface $diagnostics;

    public function __construct(
        Config_StoreInterface $configStore,
        Http_ClientInterface $httpClient,
        Diagnostics_StoreInterface $diagnostics
    ) {
        $this->configStore = $configStore;
        $this->siteIdResolver = new Engine_SiteIdResolver();
                                                                               
                                                                                 
                                                          
        $this->transport = new Engine_Transport($httpClient, $configStore, $diagnostics, 1);
        $this->diagnostics = $diagnostics;
    }

    public function generate(string $callerId, string $taskName, string $mainPayload, ?array $options = null): SoleEngineSyncReplyInterface {
        if ($this->configStore->isCallerBlocked($callerId)) {
            $this->transport->recordError("caller_blocked", "execute: blocked; caller: " . $callerId);
            return Engine_SyncReply::failed("caller_blocked");
        }
        $endpoint = $this->configStore->getEndpoint();
        $userKey = $this->configStore->getUserKey();
        if ($endpoint === null || $userKey === null) {
            $this->transport->recordError(self::ERROR_CONFIG_MISSING, "execute: endpoint or user key not configured; caller: " . $callerId);
            return Engine_SyncReply::failed(self::ERROR_CONFIG_MISSING);
        }
        $siteId = $this->siteIdResolver->resolve($this->transport->readHomeUrl());
        $payload = [
            "user_key" => $userKey,
            "site_id" => $siteId,
            "task" => $taskName,
            "payload" => $mainPayload,
            "options" => $options,
            "requester" => $callerId
        ];
        $response = $this->transport->sendRequest($endpoint . "/v1/tasks/execute", $payload);
        $decoded = $response["result"];
        if ($decoded === null) {
            $error = $response["error"] ?? Engine_TransportInterface::ERROR_API_INVALID;
            $detail = $response["detail"] ?? "";
            $contextDetail = $detail !== "" ? "; detail: " . $detail : "; no response detail captured";
            $this->transport->recordError($error, "execute: failed for task " . $taskName . "; caller: " . $callerId . $contextDetail);
            return Engine_SyncReply::failed($error);
        }
        if (empty($decoded["was_accepted"])) {
            $errorCode = $this->transport->readErrorCode($decoded) ?? Engine_TransportInterface::ERROR_API_INVALID;
            $this->transport->recordError($errorCode, $this->transport->buildErrorContext("execute: rejected for task " . $taskName, $decoded) . "; caller: " . $callerId);
            return Engine_SyncReply::failed($errorCode);
        }
        $state = isset($decoded["state"]) && \is_string($decoded["state"]) ? $decoded["state"] : "";
        if ($state === "completed") {
            $reply = isset($decoded["reply"]) && \is_array($decoded["reply"]) ? $decoded["reply"] : null;
            $text = $reply !== null && isset($reply["text"]) && \is_string($reply["text"]) ? $reply["text"] : null;
            if ($text === null) {
                $this->transport->recordError(self::ERROR_PROVIDER, $this->transport->buildErrorContext("execute: completed but reply.text missing", $decoded));
                return Engine_SyncReply::failed(self::ERROR_PROVIDER);
            }
            $rawCredits = $decoded["usage"]["credits_total"] ?? null;
            $creditsTotal = \is_numeric($rawCredits) ? (float) $rawCredits : 0.0;
            if ($creditsTotal > 0) {
                $this->diagnostics->recordCallerCredits($callerId, $creditsTotal);
            }
            $this->transport->recordSuccess();
            return Engine_SyncReply::successful($text);
        }
        if ($state === "failed") {
            $errorCode = $this->transport->readErrorCode($decoded) ?? self::ERROR_PROVIDER;
            $this->transport->recordError($errorCode, $this->transport->buildErrorContext("execute: job failed", $decoded));
            return Engine_SyncReply::failed($errorCode);
        }
                                                                             
                                                                            
                                                                            
                                                                               
        $this->transport->recordError(
            Engine_TransportInterface::ERROR_API_INVALID,
            $this->transport->buildErrorContext("execute: unexpected non-terminal state on sync endpoint", $decoded)
        );
        return Engine_SyncReply::failed(Engine_TransportInterface::ERROR_API_INVALID);
    }
}

                                                                              
                                                                         
                                                                         
                                      
final class Engine_ReplyString implements Engine_ReplyStringInterface {
    private bool $isPending;
    private bool $isSuccessful;
    private ?string $reply;
    private ?string $error;

    private function __construct(bool $isPending, bool $isSuccessful, ?string $reply, ?string $error) {
        $this->isPending = $isPending;
        $this->isSuccessful = $isSuccessful;
        $this->reply = $reply;
        $this->error = $error;
    }

    public static function pending(): self {
        return new self(true, false, null, null);
    }

    public static function successful(string $reply): self {
        return new self(false, true, $reply, null);
    }

    public static function failed(string $error): self {
        return new self(false, false, null, $error);
    }

    public function isPending(): bool {
        return $this->isPending;
    }

    public function isSuccessful(): bool {
        return $this->isSuccessful;
    }

    public function getReply(): ?string {
        return $this->reply;
    }

    public function getError(): ?string {
        return $this->error;
    }
}

final class Engine_InitialUnknown implements Engine_InitialUnknownInterface {
    public function getState(): string {
        return "unknown";
    }

    public function getStartedAt(): ?int {
        return null;
    }

    public function getFinishedAt(): ?int {
        return null;
    }
}

                                                                             
final class Engine_SemanticDisabled implements Engine_SemanticInterface, Engine_SemanticTimedInterface, Engine_InitialIndexingInterface {
    private ?Engine_SiteIdResolverInterface $siteIdResolver = null;

    public function getInitialIndexingStatus(): Indexing_InitialStatusInterface {
        return new Engine_InitialUnknown();
    }

    public function submit(string $callerId, string $taskName, string $mainPayload, ?array $options = null): \SoleEngineJobTicketInterface {
        return Engine_JobTicket::rejected("semantic_disabled");
    }

    public function getResult(string $jobId): \SoleEngineReplyStringInterface {
        return Engine_ReplyString::failed("semantic_disabled");
    }

    public function submitWithAttemptTimeout(mixed $seconds, string $callerId, string $taskName, string $mainPayload, ?array $options = null): \SoleEngineJobTicketInterface {
        if (!\is_int($seconds) || $seconds < 1) {
            return Engine_JobTicket::rejected("invalid_time_limit");
        }
        return Engine_JobTicket::rejected("semantic_disabled");
    }

    public function getResultWithAttemptTimeout(mixed $seconds, string $jobId): \SoleEngineReplyStringInterface {
        if (!\is_int($seconds) || $seconds < 1) {
            return Engine_ReplyString::failed("invalid_time_limit");
        }
        return Engine_ReplyString::failed("semantic_disabled");
    }

    public function getSiteId(): string {
        $rawUrl = "";
        if (\function_exists("home_url")) {
            $home = \home_url();
            $rawUrl = \is_string($home) ? $home : "";
        }
        $this->siteIdResolver ??= new Engine_SiteIdResolver();
        return $this->siteIdResolver->resolve($rawUrl);
    }
}

final class Engine_Semantic implements Engine_SemanticInterface, Engine_SemanticTimedInterface, Engine_InitialIndexingInterface {
                                                                         
                                                                              
    private const REHYDRATE_DROP_SAMPLES = 3;
    private const ERROR_CONFIG_MISSING = "config_missing";
    private const ERROR_PROVIDER = "provider_error";
    private const TTL_PENDING_SECONDS = 120;
    private const TTL_SUCCESS_SECONDS = 86400;
                                                                              
                                                                               
    private const TTL_DEDUP_SECONDS = 86400;
                                                                              
                                                                            
                                                                              
                                                                                
                                                                                  
                                                                                  
                                                                                
                           
                                                                              
                                                                               
                                                                                
                                                                              
                                                                              
                                                                               
                  
    private const TTL_DEDUP_SEARCH_SECONDS = 300;
                                                                         
    private const DIAGNOSTIC_RING_CAPACITY = 100;
    private const TIMED_DIAGNOSTIC_CODES = [
        'network_error', 'api_response_invalid', 'timed_transport_unavailable',
        'cache_write_failed', 'diagnostics_unavailable', 'caller_blocked',
        'config_missing', 'site_purging', 'user_key_invalid', 'account_disabled',
        'rate_limited', 'provider_unavailable', 'provider_error', 'engine_internal',
        'quota_exceeded', 'invalid_payload', 'index_invalid', 'job_not_found',
        'task_unsupported',
    ];

    private Cache_StoreInterface $cacheStore;
    private Config_StoreInterface $configStore;
    private Engine_SiteIdResolverInterface $siteIdResolver;
    private Engine_ErrorTtlResolverInterface $ttlResolver;
    private Engine_TransportInterface $transport;
                                                                              
                                                             
    private Diagnostics_StoreInterface $diagnostics;
                                                                            
                                                                           
    private Indexing_SearchHitResolverInterface $hitResolver;
    private ?Http_FactoryInterface $timed_http_factory;

    public function __construct(
        Cache_StoreInterface $cacheStore,
        Config_StoreInterface $configStore,
        Http_ClientInterface $httpClient,
        Diagnostics_StoreInterface $diagnostics,
        Indexing_SearchHitResolverInterface $hitResolver,
        ?Http_FactoryInterface $timed_http_factory = null,
        private readonly ?Indexing_InitialObservationInterface $initialObservation = null
    ) {
        $this->cacheStore = $cacheStore;
        $this->configStore = $configStore;
        $this->siteIdResolver = new Engine_SiteIdResolver();
        $this->ttlResolver = new Engine_ErrorTtlResolver();
        $this->transport = new Engine_Transport($httpClient, $configStore, $diagnostics);
        $this->diagnostics = $diagnostics;
        $this->hitResolver = $hitResolver;
        $this->timed_http_factory = $timed_http_factory;
    }

    public function getInitialIndexingStatus(): Indexing_InitialStatusInterface {
        return $this->initialObservation?->status() ?? new Engine_InitialUnknown();
    }

    public function submit(string $callerId, string $taskName, string $mainPayload, ?array $options = null): \SoleEngineJobTicketInterface {
        return $this->submitInternal( $callerId, $taskName, $mainPayload, $options, null );
    }

    public function submitWithAttemptTimeout( mixed $seconds, string $callerId, string $taskName, string $mainPayload, ?array $options = null ): \SoleEngineJobTicketInterface {
        if ( ! \is_int( $seconds ) || $seconds < 1 ) {
            return Engine_JobTicket::rejected( 'invalid_time_limit' );
        }
        try {
            return $this->submitInternal( $callerId, $taskName, $mainPayload, $options, $seconds );
        } catch ( \Throwable $exception ) {
            $this->recordTimedFailure( 'timed_transport_unavailable', 'local' );
            return Engine_JobTicket::rejected( 'timed_transport_unavailable' );
        }
    }

    private function submitInternal( string $caller_id, string $task_name, string $main_payload, ?array $options, ?int $seconds ): \SoleEngineJobTicketInterface {
        if ($this->configStore->isCallerBlocked($caller_id)) {
            $this->recordCallError($seconds, "caller_blocked", "submit: blocked; caller: " . $caller_id);
            return Engine_JobTicket::rejected("caller_blocked");
        }
        $endpoint = $this->configStore->getEndpoint();
        $user_key = $this->configStore->getUserKey();
        if ($endpoint === null || $user_key === null) {
            $this->recordCallError($seconds, self::ERROR_CONFIG_MISSING, "submit: endpoint or user key not configured; caller: " . $caller_id);
            return Engine_JobTicket::rejected(self::ERROR_CONFIG_MISSING);
        }
        $site_id = $this->getSiteId();
        $hash = $this->transport->buildHash($task_name, $main_payload, $options, $site_id, $user_key, $endpoint);
        $submit_error = $this->cacheStore->getSubmitErrorForHash($hash);
        if ( null !== $submit_error && ! ( null !== $seconds && 'network_error' === $submit_error ) ) {
            return Engine_JobTicket::rejected($submit_error);
        }
        $cached_job_id = $this->cacheStore->getJobIdForHash($hash);
        if ($cached_job_id !== null) {
            return Engine_JobTicket::accepted($cached_job_id);
        }
        $call_transport = null === $seconds ? $this->transport : $this->makeTimedTransport( $seconds );
        if ( null === $call_transport ) {
            return Engine_JobTicket::rejected( 'timed_transport_unavailable' );
        }
        $payload = [
            "user_key" => $user_key,
            "site_id" => $site_id,
            "task" => $task_name,
            "payload" => $main_payload,
            "options" => $options,
            "requester" => $caller_id
        ];
        $response = $call_transport->sendRequest( $endpoint . '/v1/tasks/submit', $payload );
        $decoded = $response["result"];
        if ($decoded === null) {
            $error = $response["error"] ?? Engine_TransportInterface::ERROR_API_INVALID;
            $detail = $response["detail"] ?? "";
            if ( null !== $seconds ) {
                $this->recordTimedFailure( $error, 'submit' );
            } else {
                $this->recordCallError($seconds,  $error, 'submit: failed for task ' . $task_name . '; caller: ' . $caller_id . ( '' !== $detail ? '; detail: ' . $detail : '' ) );
            }
            $ttl = $this->ttlResolver->getTtlForError($error);
            if ( $ttl > 0 && ! ( null !== $seconds && 'network_error' === $error ) ) {
                $this->cacheSubmitFailure($hash, $error, $ttl, $seconds);
            }
            return Engine_JobTicket::rejected($error);
        }
        if (empty($decoded["was_accepted"])) {
            $error_code = $this->transport->readErrorCode($decoded) ?? Engine_TransportInterface::ERROR_API_INVALID;
            if ( null !== $seconds && 'network_error' === $error_code ) {
                $this->recordTimedFailure( $error_code, 'submit' );
            } else {
                $this->recordCallError($seconds,  $error_code, $this->transport->buildErrorContext( 'submit: rejected for task ' . $task_name, $decoded ) . '; caller: ' . $caller_id );
            }
            $ttl = $this->ttlResolver->getTtlForError($error_code);
            if ( $ttl > 0 && ! ( null !== $seconds && 'network_error' === $error_code ) ) {
                $this->cacheSubmitFailure($hash, $error_code, $ttl, $seconds);
            }
            return Engine_JobTicket::rejected($error_code);
        }
        $job_id = isset($decoded["job_id"]) && \is_string($decoded["job_id"]) ? $decoded["job_id"] : null;
        if ($job_id === null || $job_id === "") {
            $this->recordCallError($seconds, Engine_TransportInterface::ERROR_API_INVALID, "submit: response accepted but job_id missing for task " . $task_name . "; caller: " . $caller_id);
            $ttl = $this->ttlResolver->getTtlForError(Engine_TransportInterface::ERROR_API_INVALID);
            if ($ttl > 0) {
                $this->cacheSubmitFailure($hash, Engine_TransportInterface::ERROR_API_INVALID, $ttl, $seconds);
            }
            return Engine_JobTicket::rejected(Engine_TransportInterface::ERROR_API_INVALID);
        }
        try {
            $this->cacheStore->setJobIdForHash( $hash, $job_id, self::TTL_PENDING_SECONDS );
            $this->cacheStore->setHashForJobId( $job_id, $hash, self::TTL_PENDING_SECONDS );
        } catch ( \Throwable $exception ) {
            if ( null === $seconds ) {
                throw $exception;
            }
            $this->recordTimedFailure( 'cache_write_failed', 'cache' );
        }
        $raw_credits = $decoded["usage"]["credits_total"] ?? null;
        $credits_total = \is_numeric($raw_credits) ? (float) $raw_credits : 0.0;
        if ($credits_total > 0) {
            try {
                $this->diagnostics->recordCallerCredits( $caller_id, $credits_total );
            } catch ( \Throwable $exception ) {
                if ( null === $seconds ) {
                    throw $exception;
                }
                $this->recordTimedFailure( 'diagnostics_unavailable', 'diagnostics' );
            }
        }
        $this->recordTimedSuccess( $seconds );
        return Engine_JobTicket::accepted($job_id);
    }

    public function getResult(string $jobId): \SoleEngineReplyStringInterface {
        return $this->getResultInternal( $jobId, null );
    }

    public function getResultWithAttemptTimeout( mixed $seconds, string $jobId ): \SoleEngineReplyStringInterface {
        if ( ! \is_int( $seconds ) || $seconds < 1 ) {
            return Engine_ReplyString::failed( 'invalid_time_limit' );
        }
        try {
            return $this->getResultInternal( $jobId, $seconds );
        } catch ( \Throwable $exception ) {
            $this->recordTimedFailure( 'timed_transport_unavailable', 'local' );
            return Engine_ReplyString::failed( 'timed_transport_unavailable' );
        }
    }

    private function getResultInternal( string $job_id, ?int $seconds ): \SoleEngineReplyStringInterface {
        $endpoint = $this->configStore->getEndpoint();
        $user_key = $this->configStore->getUserKey();
        if ($endpoint === null || $user_key === null) {
            $this->recordCallError($seconds, self::ERROR_CONFIG_MISSING, "poll: endpoint or user key not configured");
            return Engine_ReplyString::failed(self::ERROR_CONFIG_MISSING);
        }
        $cached_reply = $this->cacheStore->getReplyForJob($job_id);
        if (\is_array($cached_reply)) {
                                                                           
                                                                            
                                                                      
                                                                          
                                                                    
                                                                       
                                                                       
                                                                         
                                                                        
                                                             
            $cached_success = isset($cached_reply["success"]) && $cached_reply["success"] === true;
            $cached_type = isset($cached_reply["reply_type"]) && \is_string($cached_reply["reply_type"]) ? $cached_reply["reply_type"] : "";
            $cached_network_error = isset( $cached_reply['error'] ) && 'network_error' === $cached_reply['error'];
            if ( ! ( $cached_success && 'semantic_search' === $cached_type ) && ! ( null !== $seconds && $cached_network_error ) ) {
                return $this->replyFromCache($cached_reply, $seconds);
            }
        }
        $hash = $this->cacheStore->getHashForJobId($job_id);
        $site_id = $this->getSiteId();
        $payload = [
            "user_key" => $user_key,
            "site_id" => $site_id,
            "job_id" => $job_id
        ];
        $call_transport = null === $seconds ? $this->transport : $this->makeTimedTransport( $seconds );
        if ( null === $call_transport ) {
            return Engine_ReplyString::failed( 'timed_transport_unavailable' );
        }
        $response = $call_transport->sendRequest( $endpoint . '/v1/tasks/result', $payload );
        $decoded = $response["result"];
        if ($decoded === null) {
            $error = $response["error"] ?? Engine_TransportInterface::ERROR_API_INVALID;
            $detail = $response["detail"] ?? "";
                                                                                    
                                                                              
            $context_detail = $detail !== "" ? "; detail: " . $detail : "; no response detail captured";
            if ( null !== $seconds ) {
                $this->recordTimedFailure( $error, 'poll' );
            } else {
                $this->recordCallError($seconds,  $error, 'poll: failed' . $context_detail );
            }
            $ttl = $this->ttlResolver->getTtlForError($error);
            if ( $ttl > 0 && ! ( null !== $seconds && 'network_error' === $error ) ) {
                $this->cacheJobFailure($job_id, $error, $ttl, $seconds);
            }
            return Engine_ReplyString::failed($error);
        }
        if (empty($decoded["was_accepted"])) {
            $error_code = $this->transport->readErrorCode($decoded) ?? Engine_TransportInterface::ERROR_API_INVALID;
            if ( null !== $seconds && 'network_error' === $error_code ) {
                $this->recordTimedFailure( $error_code, 'poll' );
            } else {
                $this->recordCallError($seconds,  $error_code, $this->transport->buildErrorContext( 'poll: was_accepted false or missing', $decoded ) );
            }
            $ttl = $this->ttlResolver->getTtlForError($error_code);
            if ( $ttl > 0 && ! ( null !== $seconds && 'network_error' === $error_code ) ) {
                $this->cacheJobFailure($job_id, $error_code, $ttl, $seconds);
            }
            return Engine_ReplyString::failed($error_code);
        }
        $state = isset($decoded["state"]) && \is_string($decoded["state"]) ? $decoded["state"] : "";
        if ($state === "pending") {
            try {
                if ( null !== $hash ) {
                    $this->cacheStore->setJobIdForHash( $hash, $job_id, self::TTL_PENDING_SECONDS );
                    $this->cacheStore->setHashForJobId( $job_id, $hash, self::TTL_PENDING_SECONDS );
                }
            } catch ( \Throwable $exception ) {
                if ( null === $seconds ) {
                    throw $exception;
                }
                $this->recordTimedFailure( 'cache_write_failed', 'cache' );
            }
            return Engine_ReplyString::pending();
        }
        if ($state === "completed") {
            $reply = isset($decoded["reply"]) && \is_array($decoded["reply"]) ? $decoded["reply"] : null;
            $reply_type = $reply !== null && isset($reply["type"]) && \is_string($reply["type"]) ? $reply["type"] : null;
            $text = $this->extractSemanticReply($reply, $reply_type, $decoded, $seconds);
            if ($text === null) {
                $this->recordCallError($seconds,
                    self::ERROR_PROVIDER,
                    $this->transport->buildErrorContext("poll: completed but no extractable reply", $decoded)
                );
                $ttl = $this->ttlResolver->getTtlForError(self::ERROR_PROVIDER);
                if ($ttl > 0) {
                    $this->cacheJobFailure($job_id, self::ERROR_PROVIDER, $ttl, $seconds);
                }
                                                                                  
                                                                          
                                                                     
                return Engine_ReplyString::failed(self::ERROR_PROVIDER);
            }
            $cache_type = \is_string($reply_type) ? $reply_type : "semantic_text";
            $this->recordTimedSuccess( $seconds );
                                                                             
                                                                             
                                                                          
                                                                              
                                                                       
                                                                      
                                                                             
                                                                        
                                                                             
                                                                             
            try {
                if ( 'semantic_search' !== $cache_type ) {
                    $this->cacheStore->setReplyForJob(
                        $job_id,
                        $this->buildCacheReply( true, $cache_type, $text, null ),
                        self::TTL_SUCCESS_SECONDS
                    );
                }
                if ( null !== $hash ) {
                    $mapping_ttl = 'semantic_search' === $cache_type
                        ? self::TTL_DEDUP_SEARCH_SECONDS
                        : self::TTL_DEDUP_SECONDS;
                    $this->cacheStore->setJobIdForHash( $hash, $job_id, $mapping_ttl );
                    $this->cacheStore->setHashForJobId( $job_id, $hash, $mapping_ttl );
                }
            } catch ( \Throwable $exception ) {
                if ( null === $seconds ) {
                    throw $exception;
                }
                $this->recordTimedFailure( 'cache_write_failed', 'cache' );
            }
            return Engine_ReplyString::successful($text);
        }
        if ($state === "failed") {
            $error_code = $this->transport->readErrorCode($decoded) ?? self::ERROR_PROVIDER;
            if ( null !== $seconds && 'network_error' === $error_code ) {
                $this->recordTimedFailure( $error_code, 'poll' );
            } else {
                $this->recordCallError($seconds,  $error_code, $this->transport->buildErrorContext( 'poll: job failed', $decoded ) );
            }
            $ttl = $this->ttlResolver->getTtlForError($error_code);
            if ( $ttl > 0 && ! ( null !== $seconds && 'network_error' === $error_code ) ) {
                $this->cacheJobFailure($job_id, $error_code, $ttl, $seconds);
            }
                                                                             
                                                                          
                                                                
            return Engine_ReplyString::failed($error_code);
        }
        $this->recordCallError($seconds,
            self::ERROR_PROVIDER,
            $this->transport->buildErrorContext("poll: unexpected state", $decoded)
        );
        $ttl = $this->ttlResolver->getTtlForError(self::ERROR_PROVIDER);
        if ($ttl > 0) {
            $this->cacheJobFailure($job_id, self::ERROR_PROVIDER, $ttl, $seconds);
        }
                                                                                 
        return Engine_ReplyString::failed(self::ERROR_PROVIDER);
    }

    private function recordCallError(?int $seconds, string $error, string $context): void {
        if ($seconds === null) {
            $this->transport->recordError($error, $context);
            return;
        }
                                                                              
        $this->recordTimedFailure($error, 'call');
    }

    private function cacheSubmitFailure(string $hash, string $error, int $ttl, ?int $seconds): void {
        try {
            $this->cacheStore->setSubmitErrorForHash($hash, $error, $ttl);
        } catch (\Throwable $exception) {
            if ($seconds === null) {
                throw $exception;
            }
            $this->recordTimedFailure('cache_write_failed', 'cache');
        }
    }

    private function cacheJobFailure(string $jobId, string $error, int $ttl, ?int $seconds): void {
        try {
            $this->cacheStore->setReplyForJob($jobId, $this->buildCacheReply(false, null, null, $error), $ttl);
        } catch (\Throwable $exception) {
            if ($seconds === null) {
                throw $exception;
            }
            $this->recordTimedFailure('cache_write_failed', 'cache');
        }
    }

    private function recordTimedSuccess( ?int $seconds ): void {
        try {
            $this->transport->recordSuccess();
        } catch ( \Throwable $exception ) {
            if ( null === $seconds ) {
                throw $exception;
            }
            $this->recordTimedFailure( 'diagnostics_unavailable', 'diagnostics' );
        }
    }

    private function makeTimedTransport( int $seconds ): ?Engine_TransportInterface {
        try {
            if ( $this->timed_http_factory === null ) {
                $this->recordTimedFailure( 'timed_transport_unavailable', 'client' );
                return null;
            }
            $client = $this->timed_http_factory->makeClient( \min( $seconds, 30 ) );
            return new Engine_Transport( $client, $this->configStore, $this->diagnostics, 1, true );
        } catch ( \Throwable $exception ) {
            $this->recordTimedFailure( 'timed_transport_unavailable', 'client' );
            return null;
        }
    }

    private function recordTimedFailure( string $error, string $phase ): void {
                                                                              
                                                                                
        if (!\in_array($error, self::TIMED_DIAGNOSTIC_CODES, true)) {
            $error = 'limited_call_error';
        }
        $marker = 'sole_engine_timed_network_diagnostic';
        try {
            if ( 'network_error' === $error && \function_exists( 'get_transient' ) && \get_transient( $marker ) !== false ) {
                return;
            }
        } catch ( \Throwable $exception ) {
                                                                 
        }
        $timestamp = \gmdate( 'c' );
        $context   = 'limited ' . $phase . ': ' . $error;
        $before = null;
        try {
            $before = $this->diagnostics->getErrorLog();
        } catch ( \Throwable $exception ) {
                                                                                 
        }
        try {
            $this->diagnostics->recordError( $error, $context, $timestamp );
            $log      = $this->diagnostics->getErrorLog();
            $expected = \is_array($before) ? \array_slice(
                [...$before, ['code' => $error, 'context' => $context, 'timestamp' => $timestamp]],
                -self::DIAGNOSTIC_RING_CAPACITY
            ) : null;
            $recorded = $expected !== null && $before !== $expected && $log === $expected;
            if ( $recorded && 'network_error' === $error && \function_exists( 'set_transient' ) ) {
                \set_transient( $marker, 1, 60 );
            }
        } catch ( \Throwable $exception ) {
                                                                     
        }
    }

    public function getSiteId(): string {
        return $this->siteIdResolver->resolve($this->transport->readHomeUrl());
    }

       
                                                                   
                                                                                     
       
    private function extractSemanticReply(?array $reply, ?string $replyType, array $decoded, ?int $seconds): ?string {
        if ($reply === null) {
            return null;
        }
        if ($replyType === "semantic_relevance") {
            $value = isset($reply["value"]) && \is_numeric($reply["value"]) ? (float) $reply["value"] : null;
            if ($value === null) {
                return null;
            }
            $json = \json_encode(["value" => $value]);
            return \is_string($json) ? $json : null;
        }
        if ($replyType === "semantic_search") {
            $rawHits = isset($reply["hits"]) && \is_array($reply["hits"]) ? $reply["hits"] : null;
            if ($rawHits === null) {
                return null;
            }
            return $this->rehydrateSearchHits($rawHits, $seconds);
        }
                                                                   
        if (isset($reply["text"]) && \is_string($reply["text"])) {
            return $reply["text"];
        }
        return null;
    }

       
                                                                           
                                             
      
                                                                           
                                                                               
                                                                             
                                                                            
                                                                
                                                                           
                                                                         
                                                                            
                                                                           
                                                                           
      
                                                                          
                                                                           
                                                                               
                 
                                                                                
                                                                      
                                                              
       
    private function rehydrateSearchHits(array $rawHits, ?int $seconds): ?string {
        $postIds = [];
        foreach ($rawHits as $hit) {
            if (
                isset($hit["source_type"], $hit["entity_id"])
                && $hit["source_type"] === "wp_post"
                && \is_numeric($hit["entity_id"])
            ) {
                $postIds[] = (int) $hit["entity_id"];
            }
        }
        $postIds = \array_values(\array_unique($postIds));
        $postsMap = [];
        if (!empty($postIds) && \function_exists("get_posts")) {
                                                                    
                                                                                  
                                                                               
                                                                             
                                                                                
                                                                              
                                                                                       
                                                                               
                                                                       
            $publicTypes = \function_exists("get_post_types")
                ? \array_values(\get_post_types(["public" => true]))
                : ["post", "page"];
            $posts = \get_posts([
                "post__in" => $postIds,
                "post_type" => $publicTypes,
                "post_status" => "any",
                "posts_per_page" => \count($postIds),
                "no_found_rows" => true,
                "update_post_term_cache" => false,
            ]);
            foreach ($posts as $post) {
                $postsMap[$post->ID] = $post;
            }
        }

        $rehydrated = [];
        $unsupportedCount = 0;
        $orphanCount = 0;
        $ineligibleCount = 0;
        $protectedCount = 0;
        $staleVersionCount = 0;
        $attributeDropCount = 0;
                                                                         
                                                                             
                                                                              
                                                                     
                                                                                
        $dropSamples = [];
        $missingChunkCount = 0;

        foreach ($rawHits as $hit) {
            $sourceType = isset($hit["source_type"]) && \is_string($hit["source_type"]) ? $hit["source_type"] : "";
            if ($sourceType !== "wp_post") {
                $unsupportedCount++;
                continue;
            }
            $postId = isset($hit["entity_id"]) && \is_numeric($hit["entity_id"]) ? (int) $hit["entity_id"] : 0;
            if ($postId <= 0 || !isset($postsMap[$postId])) {
                $orphanCount++;
                continue;
            }
            $post = $postsMap[$postId];
                                                                            
                                                                             
                                                                           
                                                                         
            if ($this->hitResolver->isProtected($post)) {
                $protectedCount++;
                continue;
            }
            if (!$this->hitResolver->isIndexable($post)) {
                $ineligibleCount++;
                continue;
            }
            $hitVersion = isset($hit["content_version"]) && \is_string($hit["content_version"]) ? $hit["content_version"] : "";
            $field = isset($hit["field"]) && \is_string($hit["field"]) ? $hit["field"] : "";
            $chunkOrd = isset($hit["chunk_ord"]) && \is_numeric($hit["chunk_ord"]) ? (int) $hit["chunk_ord"] : -1;
            if ($field === Indexing_SearchHitResolverInterface::FIELD_PRODUCT_ATTRIBUTES) {
                $rawOrd = $hit["chunk_ord"] ?? null;
                $attributeOrd = $rawOrd === 0 || $rawOrd === "0" ? 0 : -1;
                $chunkText = $hitVersion === "" ? null : $this->hitResolver->resolveAttributeHit($post, $hitVersion, $attributeOrd);
                if ($chunkText === null) {
                                                                                   
                    $attributeDropCount++;
                    if (\count($dropSamples) < self::REHYDRATE_DROP_SAMPLES) {
                        $dropSamples[] = "attribute unavailable or stale " . $postId;
                    }
                    continue;
                }
            } elseif ($hitVersion === "" || !$this->hitResolver->isHitVersionCurrent($post, $hitVersion)) {
                $staleVersionCount++;
                if (\count($dropSamples) < self::REHYDRATE_DROP_SAMPLES) {
                    $dropSamples[] = "stale " . $postId . "/"
                        . (isset($hit["field"]) && \is_string($hit["field"]) ? $hit["field"] : "?") . "/"
                        . (isset($hit["chunk_ord"]) && \is_numeric($hit["chunk_ord"]) ? (string) (int) $hit["chunk_ord"] : "?")
                        . " hit=" . ($hitVersion === "" ? "(empty)" : \substr($hitVersion, 0, 8));
                }
                continue;
            } else {
                if ($field === "" || $chunkOrd < 0) {
                    $missingChunkCount++;
                    continue;
                }
                $chunkText = $this->hitResolver->resolveChunkText($post, $field, $chunkOrd);
                if ($chunkText === null) {
                    $missingChunkCount++;
                    continue;
                }
            }
            $rehydrated[] = [
                "score" => isset($hit["score"]) && \is_numeric($hit["score"]) ? (float) $hit["score"] : 0.0,
                "post_id" => $postId,
                "post_type" => $post->post_type,
                "field" => $field,
                "chunk_text" => $chunkText,
                "post_title" => $post->post_title ?? "",
            ];
        }

        $totalDropped = $unsupportedCount + $orphanCount + $ineligibleCount + $protectedCount
            + $staleVersionCount + $attributeDropCount + $missingChunkCount;
        if ($totalDropped > 0) {
            $total = \count($rawHits);
                                                                             
                                                                             
                                                                     
                                                  
            $parts = [];
            if ($unsupportedCount > 0) { $parts[] = "unsupported_source=" . $unsupportedCount; }
            if ($orphanCount > 0)      { $parts[] = "missing_post=" . $orphanCount; }
            if ($ineligibleCount > 0)  { $parts[] = "unpublished_or_non_public=" . $ineligibleCount; }
            if ($protectedCount > 0)   { $parts[] = "password_protected=" . $protectedCount; }
            if ($staleVersionCount > 0){ $parts[] = "stale_content_version=" . $staleVersionCount; }
            if ($attributeDropCount > 0){ $parts[] = "attribute_unavailable_or_stale=" . $attributeDropCount; }
            if ($missingChunkCount > 0){ $parts[] = "chunk_not_found=" . $missingChunkCount; }
            $detail = "rehydrate: " . $totalDropped . " of " . $total . " hits dropped (" . \implode(", ", $parts) . ")";
            if (\count($dropSamples) > 0) {
                $detail .= " | e.g. " . \implode("; ", $dropSamples);
            }
            $this->recordCallError($seconds, self::ERROR_PROVIDER, $detail);
        }

        $json = \json_encode([
            "hits" => $rehydrated,
            "coordinate_count" => \count($rawHits),
        ]);
        if (\is_string($json)) {
            return $json;
        }
        $this->recordCallError($seconds,
            self::ERROR_PROVIDER,
            "rehydrate: JSON encoding failed; raw_coordinate_count=" . \count($rawHits)
        );
        return $seconds === null ? '{"hits":[]}' : null;
    }

    private function buildCacheReply(
        bool $success,
        ?string $replyType,
        $replyValue,
        ?string $error
    ): array {
        return [
            "success" => $success,
            "reply_type" => $replyType,
            "reply_value" => $replyValue,
            "error" => $error
        ];
    }

    private function replyFromCache(array $cached, ?int $seconds): \SoleEngineReplyStringInterface {
        $success = isset($cached["success"]) ? (bool) $cached["success"] : false;
        $replyValue = $cached["reply_value"] ?? null;
        $error = isset($cached["error"]) && \is_string($cached["error"]) ? $cached["error"] : null;
        if ($success) {
            if (\is_string($replyValue)) {
                return Engine_ReplyString::successful($replyValue);
            }
                                                                              
                                                                  
            $this->recordCallError($seconds,
                self::ERROR_PROVIDER,
                "cache: semantic success entry with non-string reply_value (" . \gettype($replyValue) . ")"
            );
            return Engine_ReplyString::failed(self::ERROR_PROVIDER);
        }
        return Engine_ReplyString::failed($error ?? self::ERROR_PROVIDER);
    }

}

final class Engine_SiteIdNormalizer implements Engine_SiteIdNormalizerInterface {
    public function normalize(string $rawUrl): string {
        $rawUrl = \trim($rawUrl);
        if ($rawUrl === "") {
            return "";
        }
        $parts = \wp_parse_url($rawUrl);
        if (!\is_array($parts)) {
            return $rawUrl;
        }
        $scheme = isset($parts["scheme"]) && \is_string($parts["scheme"]) ? \strtolower($parts["scheme"]) : null;
        $host = isset($parts["host"]) && \is_string($parts["host"]) ? \strtolower($parts["host"]) : null;
        if ($scheme === null || $host === null) {
            return $rawUrl;
        }
        $port = isset($parts["port"]) ? (int) $parts["port"] : null;
        if ($port === 80 && $scheme === "http") {
            $port = null;
        }
        if ($port === 443 && $scheme === "https") {
            $port = null;
        }
        $path = isset($parts["path"]) && \is_string($parts["path"]) ? $parts["path"] : "";
        if ($path !== "/") {
            $path = \rtrim($path, "/");
        }
        $normalized = $scheme . "://" . $host;
        if ($port !== null && $port > 0) {
            $normalized .= ":" . $port;
        }
        if ($path !== "" && $path !== "/") {
            $normalized .= $path;
        }
        return $normalized;
    }
}

final class Engine_PersistedHomeReader implements Engine_SiteIdentityReaderInterface {
    private bool $hasRead = false;
    private ?string $persistedHome = null;

    public function readPersistedHome(): ?string {
        if ($this->hasRead) {
            return $this->persistedHome;
        }
        $this->hasRead = true;

        global $wpdb;
        if (!\is_object($wpdb)
            || !isset($wpdb->options)
            || !\is_string($wpdb->options)
            || !\method_exists($wpdb, "prepare")
            || !\method_exists($wpdb, "get_var")) {
            return $this->persistedHome;
        }
        $query = $wpdb->prepare(
            "SELECT option_value FROM {$wpdb->options} WHERE option_name = %s LIMIT 1",
            "home"
        );
        if (!\is_string($query)) {
            return $this->persistedHome;
        }
        $home = $wpdb->get_var($query);
        $this->persistedHome = \is_string($home) && \trim($home) !== "" ? $home : null;
        return $this->persistedHome;
    }
}

   
                                                                            
                                                                              
                                                                       
   
final class Engine_SiteIdResolver implements Engine_SiteIdResolverInterface {
    private Engine_SiteIdNormalizer $normalizer;
    private Engine_SiteIdentityReaderInterface $identityReader;
    private ?Diagnostics_StoreInterface $diagnostics;
    private static bool $fallbackRecordedThisRequest = false;
    private static bool $divergenceRecordedThisRequest = false;

    public function __construct(
        ?Engine_SiteIdentityReaderInterface $identityReader = null,
        ?Diagnostics_StoreInterface $diagnostics = null
    ) {
        $this->normalizer = new Engine_SiteIdNormalizer();
        $this->identityReader = $identityReader ?? new Engine_PersistedHomeReader();
        $this->diagnostics = $diagnostics;
    }

    public function resolve(string $requestDerivedFallback): string {
        $persistedHome = $this->identityReader->readPersistedHome();
        if ($persistedHome !== null) {
            $siteId = $this->normalizer->normalize($persistedHome);
            $this->recordConstantDivergence($siteId);
            return $siteId;
        }
        if (\defined("WPINC") && !self::$fallbackRecordedThisRequest) {
            self::$fallbackRecordedThisRequest = true;
            $diagnostics = $this->diagnostics ?? (new Diagnostics_Factory())->makeStore();
            $diagnostics->recordError(
                "site_identity_fallback",
                "site_identity: persisted home unavailable; request-derived fallback used",
                \gmdate("c")
            );
        }
        return $this->normalizer->normalize($requestDerivedFallback);
    }

       
                                                                              
      
                                                                                 
                                                                         
                                                      
      
                                                                      
                                                                             
                                                                              
                                                                            
                                             
                                                                            
                                                                         
                                                                                  
                                      
      
                                                                            
                                                                             
                                                                                  
                                                                       
                                                                             
                                                                          
                                                                   
      
                                                                                 
                                                                                
                                                                               
                                              
      
                                                                                 
       
    private function recordConstantDivergence(string $siteId): void {
        if (self::$divergenceRecordedThisRequest || !\defined("WP_HOME")) {
            return;
        }
        $constant = \WP_HOME;
        if (!\is_string($constant) || $constant === "") {
            return;
        }
        $constantSiteId = $this->normalizer->normalize(
            \function_exists("untrailingslashit") ? \untrailingslashit($constant) : \rtrim($constant, "/")
        );
        if ($constantSiteId === $siteId) {
            return;
        }
        self::$divergenceRecordedThisRequest = true;
        $diagnostics = $this->diagnostics ?? (new Diagnostics_Factory())->makeStore();
        $diagnostics->recordError(
            "site_identity_constant_divergence",
            "site_identity: WP_HOME resolves to site_id " . $constantSiteId
                . " but the persisted home row resolves to " . $siteId
                . ", and the persisted row is authoritative. If another install shares this "
                . "database row, both write to the same engine namespace and either can delete "
                . "the other's vectors.",
            \gmdate("c")
        );
    }
}

                                                                                 
                                                                                
                                                                               
                                               
final class Engine_SyncReply implements SoleEngineSyncReplyInterface {
    private bool $isSuccessful;
    private ?string $reply;
    private ?string $error;

    private function __construct(bool $isSuccessful, ?string $reply, ?string $error) {
        $this->isSuccessful = $isSuccessful;
        $this->reply = $reply;
        $this->error = $error;
    }

    public static function successful(string $reply): self {
        return new self(true, $reply, null);
    }

    public static function failed(string $error): self {
        return new self(false, null, $error);
    }

    public function isSuccessful(): bool {
        return $this->isSuccessful;
    }

    public function getReply(): ?string {
        return $this->reply;
    }

    public function getError(): ?string {
        return $this->error;
    }
}

                                                                   
                                                                       
                                                                        
                                                                    
                   
final class Engine_Transport implements Engine_TransportInterface {
    private const HASH_PREFIX = "sole_engine";

    private Http_ClientInterface $httpClient;
    private Config_StoreInterface $configStore;
    private Diagnostics_StoreInterface $diagnostics;
                                                                              
                                                                              
                                                                                
                                                                              
                                                                                 
                                                                                 
                                 
    private ?int $maxAttemptsOverride;
    private bool $timed_call;
    private bool $noRedirect;
    private bool $preserveRawBody;
    private bool $recordEvidence;

    public function __construct(
        Http_ClientInterface $httpClient,
        Config_StoreInterface $configStore,
        Diagnostics_StoreInterface $diagnostics,
        ?int $maxAttemptsOverride = null,
        bool $timed_call = false,
        bool $noRedirect = false,
        bool $preserveRawBody = false,
        bool $recordEvidence = true
    ) {
        $this->httpClient = $httpClient;
        $this->configStore = $configStore;
        $this->diagnostics = $diagnostics;
        $this->maxAttemptsOverride = $maxAttemptsOverride;
        $this->timed_call           = $timed_call;
        $this->noRedirect           = $noRedirect;
        $this->preserveRawBody      = $preserveRawBody;
        $this->recordEvidence       = $recordEvidence;
    }

    public function sendRequest(string $url, array $payload): array {
        if ($this->noRedirect && !($this->httpClient instanceof Http_NoRedirectClientInterface)) {
            return ["result" => null, "error" => "scoped_transport_unavailable", "detail" => "", "status" => 0];
        }
        $attempts = $this->maxAttemptsOverride ?? $this->configStore->getTotalAttempts();
        if ($attempts < 1) {
            $attempts = 1;
        }
        $lastDetail = "";
        $lastStatus = 0;
        for ($index = 0; $index < $attempts; $index += 1) {
            try {
                $response = $this->noRedirect && $this->httpClient instanceof Http_NoRedirectClientInterface
                    ? $this->httpClient->postJsonNoRedirect($url, $payload)
                    : $this->httpClient->postJson( $url, $payload );
            } catch ( \Throwable $exception ) {
                if ( ! $this->timed_call ) {
                    throw $exception;
                }
                return array(
                    'result' => null,
                    'error'  => 'timed_transport_unavailable',
                    'detail' => '',
                    'status' => 0,
                );
            }
            $lastStatus = $response->getStatus();
            if ($response->getError() !== null) {
                $lastDetail = $response->getError();
                continue;
            }
            if ($response->getStatus() >= 500) {
                                                                                  
                                                                                   
                                                                                    
                                                                                     
                                                                                    
                                                                                     
                                                                                    
                $decoded500 = $this->decodeResponse($response->getBody());
                if ($decoded500 !== null && \array_key_exists("was_accepted", $decoded500)) {
                    if ($this->recordEvidence) {
                        $this->recordResponseEvidence( $decoded500, $payload );
                    }
                    $result = [
                        "result" => $decoded500,
                        "error" => null,
                        "detail" => "",
                        "status" => $response->getStatus()
                    ];
                    if ($this->preserveRawBody) {
                        $result['raw_body'] = $response->getBody();
                    }
                    return $result;
                }
                $lastDetail = "HTTP " . $response->getStatus() . ": " . \substr($response->getBody(), 0, 200);
                continue;
            }
            $decoded = $this->decodeResponse($response->getBody());
            if ($decoded === null) {
                                                               
                return [
                    "result" => null,
                    "error" => Engine_TransportInterface::ERROR_API_INVALID,
                    "detail" => "HTTP " . $response->getStatus() . ": " . \substr($response->getBody(), 0, 200),
                    "status" => $response->getStatus()
                ];
            }
            if ($this->recordEvidence) {
                $this->recordResponseEvidence( $decoded, $payload );
            }
            $result = [
                "result" => $decoded,
                "error" => null,
                "detail" => "",
                "status" => $response->getStatus()
            ];
            if ($this->preserveRawBody) {
                $result['raw_body'] = $response->getBody();
            }
            return $result;
        }
                                                                            
                                  
        return [
            "result" => null,
            "error" => Engine_TransportInterface::ERROR_NETWORK,
            "detail" => $lastDetail,
            "status" => $lastStatus
        ];
    }

    public function buildHash(string $task, string $payload, ?array $options, string $siteId, string $userKey, string $endpoint): string {
        $normalizedOptions = $this->normalizeOptions($options);
                                                                            
                                                                          
        $encoded = \json_encode(
            [
                "prefix" => self::HASH_PREFIX,
                "task" => $task,
                "payload" => $payload,
                "options" => $normalizedOptions,
                "site_id" => $siteId,
                "user_key" => $userKey,
                "endpoint" => $endpoint
            ]
        );
        if (!\is_string($encoded)) {
            $encoded = $task . "|" . $payload . "|" . $siteId;
        }
        return \hash("sha256", $encoded);
    }

    public function readErrorCode(array $decoded): ?string {
        if (!isset($decoded["error"]) || !\is_array($decoded["error"])) {
            return null;
        }
        $code = $decoded["error"]["code"] ?? null;
        if (!\is_string($code)) {
            return null;
        }
        return $code;
    }

    public function buildErrorContext(string $phase, array $decoded): string {
        $message = $this->readErrorMessage($decoded);
        if ($message !== null) {
            return $phase . "; message: " . $message;
        }
        return $phase . "; response: " . $this->summarizeResponse($decoded);
    }

    public function readHomeUrl(): string {
        if (\function_exists("home_url")) {
            $value = \home_url();
            if (\is_string($value)) {
                return $value;
            }
        }
        return "";
    }

    public function recordSuccess(): void {
        $this->diagnostics->recordSuccess(\gmdate("c"));
    }

    public function recordError(string $code, string $context): void {
        $this->diagnostics->recordError($code, $context, \gmdate("c"));
    }

    private function recordResponseEvidence( array $decoded, array $payload ): void {
        try {
            $this->recordCredentialEvidenceFromResponse( $decoded, $payload );
        } catch ( \Throwable $exception ) {
            if ( ! $this->timed_call ) {
                throw $exception;
            }
            try {
                $this->diagnostics->recordError( 'diagnostics_unavailable', 'limited credential evidence unavailable', \gmdate( 'c' ) );
            } catch ( \Throwable $diagnostic_exception ) {
                                                                                       
            }
        }
    }

    private function recordCredentialEvidenceFromResponse(array $decoded, array $payload): void {
        $userKey = $payload["user_key"] ?? null;
        if (!\is_string($userKey) || $userKey === "") {
            return;
        }
        $timestamp = \gmdate("c");
        if (($decoded["was_accepted"] ?? null) === true) {
            $this->diagnostics->recordCredentialEvidence($userKey, "verified", $timestamp);
            return;
        }
        if ($this->readErrorCode($decoded) === "user_key_invalid") {
            $this->diagnostics->recordCredentialEvidence($userKey, "invalid", $timestamp);
        }
    }

    private function readErrorMessage(array $decoded): ?string {
        if (!isset($decoded["error"]) || !\is_array($decoded["error"])) {
            return null;
        }
        $message = $decoded["error"]["message"] ?? null;
        return \is_string($message) ? $message : null;
    }

    private function normalizeOptions(?array $options): ?array {
        if ($options === null) {
            return null;
        }
        $normalized = $options;
        $this->sortRecursive($normalized);
        return $normalized;
    }

    private function sortRecursive(array &$value): void {
        foreach ($value as &$entry) {
            if (\is_array($entry)) {
                $this->sortRecursive($entry);
            }
        }
        \ksort($value, SORT_STRING);
    }

    private function decodeResponse(string $body): ?array {
        $decoded = \json_decode($body, true);
        if (!\is_array($decoded)) {
            return null;
        }
        return $decoded;
    }

    private function summarizeResponse(?array $decoded): string {
        if ($decoded === null) {
            return "null";
        }
        $safe = $decoded;
        unset($safe["user_key"]);
        $json = \json_encode($safe, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if (!\is_string($json)) {
            return "(unserializable)";
        }
        return \strlen($json) > 500 ? \substr($json, 0, 500) . "..." : $json;
    }
}
