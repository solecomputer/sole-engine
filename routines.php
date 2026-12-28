<?php

declare(strict_types=1);

namespace SoleEngineWP;

if (!defined("ABSPATH")) {
    exit;
}

   
                   
  
                                           
                                 
  
                                                                          
   

require_once __DIR__ . "/contracts.php";


                                                                             
                              
                                                                             
                                                                 
interface Routines_OwnerReaderInterface {
                                                                 
    public function read(): Routines_OwnerReadingInterface;

                                                                                 
    public function readAfterCheck(?string $error): Routines_OwnerReadingInterface;
}

                                                                       
interface Routines_OwnerReadingInterface {
    public function getField(string $id): string;

                                                       
    public function getNotice(): ?array;

                                                
    public function toArray(): array;
}

                                                                               
      
interface Routines_PurgeTargetInterface {
    public function getBase(): string;
    public function getSiteId(): string;
    public function getUrl(): string;
                                                                      
    public function getPayload(): array;
                                                 
    public function getBinding(): string;
                                                            
    public function isBoundBy(string $binding): bool;
}

                                                                         
                                                                            
                                                                        
                                                                       
interface Routines_TtlPostureCheckInterface {
       
                                                                         
                                                  
       
    public function findViolations(Engine_ErrorTtlResolverInterface $resolver): array;
}


                                                                             
         
                                                                             
  
         


                                                                             
        
                                                                             
  
         


                                                                             
          
                                                                             
                                                                             
                                                                          
                                                                               
                                                                        
                                                                            
                               
  
                                                                            
                                                                              
                                                                            
                                                                             
  
                                                                              
                                                                               
final class Routines_AccountStatusReading {

                                                                                
                                                                               
                                                                           
                                                                            
                                                            
    public static function read(?array $decoded): array {
        if ($decoded === null) {
            return ["ok" => false, "error" => "api_response_invalid"];
        }
        if (($decoded["was_accepted"] ?? null) !== true) {
            $code = $decoded["error"]["code"] ?? null;
            return [
                "ok" => false,
                                                                            
                                                                              
                "error" => \is_string($code) && $code !== "" ? $code : "api_response_invalid"
            ];
        }
        return [
            "ok" => true,
            "status" => isset($decoded["account_status"]) && \is_string($decoded["account_status"])
                ? $decoded["account_status"]
                : "unknown",
            "quota" => isset($decoded["quota"]) && \is_array($decoded["quota"]) ? $decoded["quota"] : []
        ];
    }
}

                                                                              
                                                                           
                                      
final class Routines_QuotaPresentation {
                                                                                                              
    public static function fromQuota(array $quota, bool $eligible): array {
        $unknown = ["quota_display" => "unknown", "quota_percent_display" => "unknown"];
        if (!$eligible || !isset($quota["credits_used"], $quota["credits_limit"])) {
            return $unknown;
        }
        $used = $quota["credits_used"];
        $limit = $quota["credits_limit"];
        if (
            (!\is_int($used) && !\is_float($used))
            || (!\is_int($limit) && !\is_float($limit))
            || !\is_finite((float) $used)
            || !\is_finite((float) $limit)
            || $used < 0
            || $limit <= 0
        ) {
            return $unknown;
        }
        return [
            "quota_display" => self::formatNumber((float) $used) . " of " . self::formatNumber((float) $limit),
            "quota_percent_display" => \number_format(((float) $used / (float) $limit) * 100, 2, ".", "") . "%",
        ];
    }

    private static function formatNumber(float $value): string {
        return \rtrim(\rtrim(\number_format($value, 2, ".", ","), "0"), ".");
    }
}

final class Routines_DiagnosticsSummary {
    public const FALLBACK = "Engine status is not fully verified; review the details below.";

    public static function fromReadings(?string $health, string $credential, ?string $account): string {
        if ($health !== "ok") {
            return self::FALLBACK;
        }
        if ($credential === "verified" && $account === "active") {
            return "Last recorded checks show Engine healthy and the saved key accepted.";
        }
        if ($credential === "missing") {
            return "Engine health can be checked, but no user key is saved.";
        }
        if ($credential === "invalid") {
            return "Engine is reachable, but the saved key was rejected.";
        }
        return self::FALLBACK;
    }

    public static function forAccountOutcome(
        bool $succeeded,
        ?string $error,
        ?string $health,
        string $credential,
        ?string $account
    ): string {
        if (!$succeeded && $error !== "user_key_invalid") {
            return self::FALLBACK;
        }
        return self::fromReadings($health, $credential, $account);
    }
}

                                                                              
                                                                              
                                                  
final class Routines_CredentialStatusReading {
                                                                                         
    public static function read(Config_StoreInterface $config, Diagnostics_StoreInterface $diagnostics): array {
        $readiness = new Engine_CredentialReadiness($config, $diagnostics);
        if ($readiness->getState() === \SoleEngineCredentialReadinessInterface::STATE_MISSING) {
            return [
                "state" => $readiness->getState(),
                "label" => "missing",
                "remediation" => "Enter an Engine user key and save the settings, then verify it with an account check.",
                "checked_at" => null,
            ];
        }
        if ($readiness->getState() === \SoleEngineCredentialReadinessInterface::STATE_INVALID) {
            return [
                "state" => $readiness->getState(),
                "label" => "invalid — rejected by API",
                "remediation" => "Replace the saved user key with a valid key from your SOLE account, then verify it again.",
                "checked_at" => $readiness->getCheckedAt(),
            ];
        }
        if ($readiness->getState() === \SoleEngineCredentialReadinessInterface::STATE_VERIFIED) {
            return [
                "state" => $readiness->getState(),
                "label" => "verified — accepted by API",
                "remediation" => "No action needed.",
                "checked_at" => $readiness->getCheckedAt(),
            ];
        }
        return [
            "state" => $readiness->getState(),
            "label" => "present — not verified",
            "remediation" => "Run Refresh Account Status to verify this saved key.",
            "checked_at" => null,
        ];
    }

                                                       
    public static function noticeFor(string $state): ?array {
        return match ($state) {
            \SoleEngineCredentialReadinessInterface::STATE_MISSING => [
                "level" => "warning",
                "text" => "Sole Engine is not configured yet.",
            ],
            \SoleEngineCredentialReadinessInterface::STATE_INVALID => [
                "level" => "error",
                "text" => "Sole Engine rejected the saved user key. Replace it with a valid key from your SOLE account, then verify it again.",
            ],
            \SoleEngineCredentialReadinessInterface::STATE_UNVERIFIED => [
                "level" => "warning",
                "text" => "Sole Engine has a saved user key, but it has not been verified. Open Sole Engine Diagnostics and refresh Account Status.",
            ],
            default => null,
        };
    }
}

                                                                          
                                                                                
final class Routines_TtlPostureCheck implements Routines_TtlPostureCheckInterface {
                                                                              
                                                               
    private const UNMATCHABLE_CODE = "a_code_no_arm_can_match_xyzzy";

                                                                               
                                                            
    private const ADMIN_CURE_CODES = ["user_key_invalid", "account_disabled"];

                                                                             
                                                              
    private const RETIRED_CODES = ["timeout", "rates_missing"];

    private const EXPECTED_DEFAULT = 180;

    public function findViolations(Engine_ErrorTtlResolverInterface $resolver): array {
        $violations = [];

        foreach (self::ADMIN_CURE_CODES as $code) {
            $ttl = $resolver->getTtlForError($code);
            if ($ttl !== 0) {
                $violations[] = $code . " is an administrator-cure fault and must never be cached, got " . $ttl . "s";
            }
        }

                                                                                
                                                                         
        if ($resolver->getTtlForError("quota_exceeded") === 0) {
            $violations[] = "quota_exceeded must stay cached: its cure is time, not an administrator action";
        }

        $default = $resolver->getTtlForError(self::UNMATCHABLE_CODE);
        foreach (self::RETIRED_CODES as $code) {
            if ($resolver->getTtlForError($code) !== $default) {
                $violations[] = $code . " is retired but carries a live rule of its own";
            }
        }

        if ($default !== self::EXPECTED_DEFAULT) {
            $violations[] = "unknown code: expected the " . self::EXPECTED_DEFAULT . "s default, got " . $default . "s";
        }

        return $violations;
    }

    public function describeDefault(Engine_ErrorTtlResolverInterface $resolver): int {
        return $resolver->getTtlForError(self::UNMATCHABLE_CODE);
    }
}

   
                                                                                       
                                                                 
   
/*
 * WPORG-REVIEWER-NOTE:
 * These administrator-only AJAX handlers verify manage_options and a nonce before reading input. Task and service-issued job IDs are outer-trimmed opaque identifiers, payload is opaque transport content, and options are forwarded as the decoded array only when decoding yields an array; otherwise null is passed and submission continues. These handlers pass the values to fixed submit or result-poll calls and do not interpret them as SQL, markup, file paths, or executable code, so content-changing sanitization would corrupt valid requests.
 */
final class Routines_AdminConsole implements Routines_RoutineInterface {
    public function execute(): void {
        \add_action("wp_ajax_sole_engine_console_llm_submit", function (): void {
            if (!\current_user_can("manage_options")) {
                \wp_send_json_error(["error" => "forbidden"], 403);
                return;
            }
            \check_ajax_referer("sole_engine_console", "_wpnonce");
            $task = isset($_POST["task"]) && \is_string($_POST["task"]) ? \trim(\wp_unslash($_POST["task"])) : "";
            $payload = isset($_POST["payload"]) && \is_string($_POST["payload"]) ? \wp_unslash($_POST["payload"]) : "";
            $optionsRaw = isset($_POST["options"]) && \is_string($_POST["options"]) ? \wp_unslash($_POST["options"]) : "";
            if ($task === "" || $payload === "") {
                \wp_send_json_error(["error" => "invalid_payload"]);
                return;
            }
            $options = null;
            if ($optionsRaw !== "") {
                $decoded = \json_decode($optionsRaw, true);
                if (\is_array($decoded)) {
                    $options = $decoded;
                }
            }
            $llm = sole_engine_llm();
            $ticket = $llm->submit("sole-engine-console", $task, $payload, $options);
            \wp_send_json_success([
                "was_accepted" => $ticket->wasAccepted(),
                "job_id" => $ticket->getJobId(),
                "error" => $ticket->getError(),
            ]);
        });

        \add_action("wp_ajax_sole_engine_console_llm_poll", function (): void {
            if (!\current_user_can("manage_options")) {
                \wp_send_json_error(["error" => "forbidden"], 403);
                return;
            }
            \check_ajax_referer("sole_engine_console", "_wpnonce");
            $jobId = isset($_POST["job_id"]) && \is_string($_POST["job_id"]) ? \trim(\wp_unslash($_POST["job_id"])) : "";
            if ($jobId === "") {
                \wp_send_json_error(["error" => "invalid_payload"]);
                return;
            }
            $llm = sole_engine_llm();
            $result = $llm->getResult($jobId);
            \wp_send_json_success([
                "is_pending" => $result->isPending(),
                "is_successful" => $result->isSuccessful(),
                "reply" => $result->getReply(),
                "error" => $result->getError(),
            ]);
        });

        \add_action("wp_ajax_sole_engine_console_semantic_submit", function (): void {
            if (!\current_user_can("manage_options")) {
                \wp_send_json_error(["error" => "forbidden"], 403);
                return;
            }
            \check_ajax_referer("sole_engine_console", "_wpnonce");
            $task = isset($_POST["task"]) && \is_string($_POST["task"]) ? \trim(\wp_unslash($_POST["task"])) : "";
            $payload = isset($_POST["payload"]) && \is_string($_POST["payload"]) ? \wp_unslash($_POST["payload"]) : "";
            $optionsRaw = isset($_POST["options"]) && \is_string($_POST["options"]) ? \wp_unslash($_POST["options"]) : "";
            if ($task === "" || $payload === "") {
                \wp_send_json_error(["error" => "invalid_payload"]);
                return;
            }
            $options = null;
            if ($optionsRaw !== "") {
                $decoded = \json_decode($optionsRaw, true);
                if (\is_array($decoded)) {
                    $options = $decoded;
                }
            }
            $ticket = sole_engine_semantic()->submit("sole-engine-console", $task, $payload, $options);
            \wp_send_json_success([
                "was_accepted" => $ticket->wasAccepted(),
                "job_id" => $ticket->getJobId(),
                "error" => $ticket->getError(),
            ]);
        });

        \add_action("wp_ajax_sole_engine_console_semantic_poll", function (): void {
            if (!\current_user_can("manage_options")) {
                \wp_send_json_error(["error" => "forbidden"], 403);
                return;
            }
            \check_ajax_referer("sole_engine_console", "_wpnonce");
            $jobId = isset($_POST["job_id"]) && \is_string($_POST["job_id"]) ? \trim(\wp_unslash($_POST["job_id"])) : "";
            if ($jobId === "") {
                \wp_send_json_error(["error" => "invalid_payload"]);
                return;
            }
            $result = sole_engine_semantic()->getResult($jobId);
            \wp_send_json_success([
                "is_pending" => $result->isPending(),
                "is_successful" => $result->isSuccessful(),
                "reply" => $result->getReply(),
                "error" => $result->getError(),
            ]);
        });
    }

    public function renderConsole(): void {
        $showSemantic = sole_engine_semantic_enabled();
        $consoleNonce = \wp_create_nonce("sole_engine_console");

        echo "<hr style=\"margin:24px 0;\" />";
        echo "<h2>Console</h2>";
        echo "<p class=\"description\">Test the engine directly using the public contract. Each request uses your quota.</p>";

        echo "<h3>LLM</h3>";
        echo '<table class="form-table" role="presentation">';
        echo "<tr>";
        echo "<th scope=\"row\"><label for=\"sole_engine_console_llm_task\">Task</label></th>";
        echo "<td>";
        echo "<select id=\"sole_engine_console_llm_task\">";
        echo "<option value=\"chat\">chat</option>";
        echo "<option value=\"translate\">translate</option>";
        echo "<option value=\"summary\">summary</option>";
        echo "</select>";
        echo "</td>";
        echo "</tr>";
        echo "<tr>";
        echo "<th scope=\"row\"><label for=\"sole_engine_console_llm_preset\">Preset</label></th>";
        echo "<td><select id=\"sole_engine_console_llm_preset\"><option value=\"\">-- select preset --</option></select></td>";
        echo "</tr>";
        echo "<tr>";
        echo "<th scope=\"row\"><label for=\"sole_engine_console_llm_payload\">Payload</label></th>";
        echo "<td><textarea id=\"sole_engine_console_llm_payload\" rows=\"4\" class=\"large-text\"></textarea></td>";
        echo "</tr>";
        echo "<tr id=\"sole_engine_console_llm_row_targetLanguage\" style=\"display:none;\">";
        echo "<th scope=\"row\"><label for=\"sole_engine_console_llm_targetLanguage\">targetLanguage</label></th>";
        echo "<td><input type=\"text\" id=\"sole_engine_console_llm_targetLanguage\" class=\"regular-text\" /></td>";
        echo "</tr>";
        echo "<tr id=\"sole_engine_console_llm_row_sourceLanguage\" style=\"display:none;\">";
        echo "<th scope=\"row\"><label for=\"sole_engine_console_llm_sourceLanguage\">sourceLanguage (optional)</label></th>";
        echo "<td><input type=\"text\" id=\"sole_engine_console_llm_sourceLanguage\" class=\"regular-text\" /></td>";
        echo "</tr>";
        echo "<tr id=\"sole_engine_console_llm_row_size\" style=\"display:none;\">";
        echo "<th scope=\"row\"><label for=\"sole_engine_console_llm_size\">size (optional)</label></th>";
        echo "<td><input type=\"text\" id=\"sole_engine_console_llm_size\" class=\"regular-text\" /></td>";
        echo "</tr>";
        echo "<tr id=\"sole_engine_console_llm_row_extra\" style=\"display:none;\">";
        echo "<th scope=\"row\"><label for=\"sole_engine_console_llm_extra\">extra (optional)</label></th>";
        echo "<td><input type=\"text\" id=\"sole_engine_console_llm_extra\" class=\"regular-text\" /></td>";
        echo "</tr>";
        echo "</table>";
        echo "<div style=\"margin-top:8px;\">";
        echo "<button type=\"button\" class=\"button button-primary\" id=\"sole_engine_console_llm_send\">Send</button>";
        echo "</div>";
        echo "<h4 style=\"margin-top:16px;\">Output</h4>";
        echo "<textarea readonly rows=\"10\" id=\"sole_engine_console_llm_output\" style=\"width:100%;font-family:monospace;font-size:12px;\"></textarea>";

        if ($showSemantic) {
            echo "<h3 style=\"margin-top:24px;\">Semantic</h3>";
            echo '<table class="form-table" role="presentation">';
            echo "<tr>";
            echo "<th scope=\"row\"><label for=\"sole_engine_console_semantic_task\">Task</label></th>";
            echo "<td>";
            echo "<select id=\"sole_engine_console_semantic_task\">";
            echo "<option value=\"relevance\">relevance</option>";
            echo "<option value=\"search\">search</option>";
            echo "</select>";
            echo "</td>";
            echo "</tr>";
            echo "<tr>";
            echo "<th scope=\"row\"><label for=\"sole_engine_console_semantic_preset\">Preset</label></th>";
            echo "<td><select id=\"sole_engine_console_semantic_preset\"><option value=\"\">-- select preset --</option></select></td>";
            echo "</tr>";
            echo "<tr id=\"sole_engine_console_semantic_row_text_a\">";
            echo "<th scope=\"row\"><label for=\"sole_engine_console_semantic_text_a\">Text A</label></th>";
            echo "<td><textarea id=\"sole_engine_console_semantic_text_a\" rows=\"3\" class=\"large-text\"></textarea></td>";
            echo "</tr>";
            echo "<tr id=\"sole_engine_console_semantic_row_text_b\">";
            echo "<th scope=\"row\"><label for=\"sole_engine_console_semantic_text_b\">Text B</label></th>";
            echo "<td><textarea id=\"sole_engine_console_semantic_text_b\" rows=\"3\" class=\"large-text\"></textarea></td>";
            echo "</tr>";
            echo "<tr id=\"sole_engine_console_semantic_row_query\" style=\"display:none;\">";
            echo "<th scope=\"row\"><label for=\"sole_engine_console_semantic_query\">Query</label></th>";
            echo "<td><textarea id=\"sole_engine_console_semantic_query\" rows=\"3\" class=\"large-text\"></textarea></td>";
            echo "</tr>";
            echo "<tr id=\"sole_engine_console_semantic_row_top_k\" style=\"display:none;\">";
            echo "<th scope=\"row\"><label for=\"sole_engine_console_semantic_top_k\">top_k (optional)</label></th>";
            echo "<td><input type=\"number\" id=\"sole_engine_console_semantic_top_k\" class=\"small-text\" min=\"1\" max=\"50\" /></td>";
            echo "</tr>";
            echo "<tr id=\"sole_engine_console_semantic_row_post_types\" style=\"display:none;\">";
            echo "<th scope=\"row\"><label for=\"sole_engine_console_semantic_post_types\">post_types (optional, comma-separated): hides other types from the results shown here, after top_k</label></th>";
            echo "<td><input type=\"text\" id=\"sole_engine_console_semantic_post_types\" class=\"regular-text\" /></td>";
            echo "</tr>";
            echo "</table>";
            echo "<div style=\"margin-top:8px;\">";
            echo "<button type=\"button\" class=\"button button-primary\" id=\"sole_engine_console_semantic_send\">Send</button>";
            echo "</div>";
            echo "<h4 style=\"margin-top:16px;\">Output</h4>";
            echo "<textarea readonly rows=\"10\" id=\"sole_engine_console_semantic_output\" style=\"width:100%;font-family:monospace;font-size:12px;\"></textarea>";
        }

        echo "<input type=\"hidden\" id=\"sole_engine_console_nonce\" value=\"" . \esc_attr($consoleNonce) . "\" />";
    }
}

   
                                               
   
final class Routines_AdminDiagnostics implements Routines_RoutineInterface {
    public function execute(): void {
        \add_action("admin_notices", function (): void {
            if (!\current_user_can("manage_options")) {
                return;
            }
                                                                               
            $credential = Routines_CredentialStatusReading::read(
                (new Config_Factory())->makeStore(),
                (new Diagnostics_Factory())->makeStore()
            );
            $notice = Routines_CredentialStatusReading::noticeFor($credential["state"]);
            if ($notice !== null) {
                echo '<div class="notice notice-' . \esc_attr($notice["level"]) . '" id="sole_engine_notice"><p>'
                    . \esc_html($notice["text"]) . '</p></div>';
            }
        });

        \add_action("wp_ajax_sole_engine_health_check", function (): void {
            if (!\current_user_can("manage_options")) {
                \wp_send_json_error(["error" => "forbidden"], 403);
                return;
            }
            \check_ajax_referer("sole_engine_diagnostics", "_wpnonce");
            $config = new Config_Factory();
            $store = $config->makeStore();
            $endpoint = $store->getEndpoint();
            if ($endpoint === null) {
                \wp_send_json_error(["error" => "config_missing", "summary" => Routines_DiagnosticsSummary::FALLBACK]);
                return;
            }
            $http = new Http_Factory();
            $client = $http->makeClient(10);
            $url = \rtrim($endpoint, "/") . "/v1/health";
            $response = $client->getJson($url);
            $decoded = $this->decodeJson($response);
            if ($decoded === null) {
                \wp_send_json_error([
                    "error" => $response->getError() !== null ? "network_error" : "api_response_invalid",
                    "summary" => Routines_DiagnosticsSummary::FALLBACK,
                ]);
                return;
            }
            if ($response->getStatus() < 200 || $response->getStatus() >= 300) {
                $errorCode = $this->readErrorCode($decoded);
                \wp_send_json_error([
                    "error" => $errorCode,
                    "message" => $this->diagnosticErrorMessage($errorCode),
                    "summary" => Routines_DiagnosticsSummary::FALLBACK,
                ]);
                return;
            }
            $status = isset($decoded["status"]) && \is_string($decoded["status"]) ? $decoded["status"] : "unknown";
            $timestamp = \gmdate("c");
            $diagnostics = new Diagnostics_Factory();
            $store = $diagnostics->makeStore();
            $store->recordHealthStatus($status, $timestamp);
            \wp_send_json_success([
                "status" => $status,
                "timestamp" => $timestamp,
                "summary" => $this->readSummary(),
            ]);
        });

        \add_action("wp_ajax_sole_engine_account_status", function (): void {
            if (!\current_user_can("manage_options")) {
                \wp_send_json_error(["error" => "forbidden"], 403);
                return;
            }
            \check_ajax_referer("sole_engine_diagnostics", "_wpnonce");
            $config = new Config_Factory();
            $store = $config->makeStore();
            $endpoint = $store->getEndpoint();
            $userKey = $store->getUserKey();
            if ($endpoint === null || $userKey === null) {
                \wp_send_json_error([
                    "error" => "config_missing",
                    "reading" => $this->makeOwnerReader()->readAfterCheck("config_missing")->toArray(),
                ]);
                return;
            }
            $http = new Http_Factory();
            $client = $http->makeClient(10);
            $payload = [
                "user_key" => $userKey,
                "site_id" => (new Engine_SiteIdResolver())->resolve(\home_url())
            ];
            $url = \rtrim($endpoint, "/") . "/v1/account/status";
            $response = $client->postJson($url, $payload);
            $decoded = $this->decodeJson($response);
            if ($decoded === null) {
                $errorCode = $response->getError() !== null ? "network_error" : "api_response_invalid";
                \wp_send_json_error([
                    "error" => $errorCode,
                    "message" => $this->diagnosticErrorMessage($errorCode),
                    "reading" => $this->makeOwnerReader()->readAfterCheck($errorCode)->toArray(),
                ]);
                return;
            }
            $reading = Routines_AccountStatusReading::read($decoded);
            $diagnostics = new Diagnostics_Factory();
            $diagnosticsStore = $diagnostics->makeStore();
            if ($reading["ok"] !== true) {
                if ($reading["error"] === "user_key_invalid") {
                    $diagnosticsStore->recordCredentialEvidence($userKey, "invalid", \gmdate("c"));
                }
                \wp_send_json_error([
                    "error" => $reading["error"],
                    "message" => $this->diagnosticErrorMessage($reading["error"]),
                    "reading" => $this->makeOwnerReader()->readAfterCheck($reading["error"])->toArray(),
                ]);
                return;
            }
            $timestamp = \gmdate("c");
            $diagnosticsStore->recordCredentialEvidence($userKey, "verified", $timestamp);
                                                                               
                                                  
            $diagnosticsStore->recordAccountReading(
                \rtrim($endpoint, "/"),
                $userKey,
                $reading["status"],
                $reading["quota"],
                $timestamp
            );
            \wp_send_json_success(["reading" => $this->makeOwnerReader()->read()->toArray()]);
        });

        \add_action("wp_ajax_sole_engine_purge_site", function (): void {
            if (!\current_user_can("manage_options")) {
                \wp_send_json_error(["error" => "forbidden"], 403);
                return;
            }
            \check_ajax_referer("sole_engine_diagnostics", "_wpnonce");
            $target = $this->readPurgeTarget();
            if ($target === null) {
                \wp_send_json_error([
                    "error" => "config_missing",
                    "message" => "Nothing was purged: a purge needs a saved user key and a valid Engine endpoint.",
                ]);
                return;
            }
                                                                            
                                                                             
                                          
            $binding = isset($_POST["target"]) && \is_string($_POST["target"]) ? \wp_unslash($_POST["target"]) : "";
            if (!$target->isBoundBy($binding)) {
                \wp_send_json_error([
                    "error" => "purge_target_changed",
                    "message" => "Nothing was purged: the Engine address, site address or key is not the one "
                        . "this page was loaded with. Reload the page, then try again.",
                ]);
                return;
            }
            $http = new Http_Factory();
            $client = $http->makeClient(30);
            $payload = $target->getPayload();
            $url = $target->getUrl();
            $response = $client->postJson($url, $payload);
            if ($response->getError() !== null) {
                \wp_send_json_error(["error" => "network_error"]);
                return;
            }
                                                                          
                                                                          
                                                                             
                                            
            $decoded = \json_decode($response->getBody(), true);
            $alreadyPurging = false;
            if (\is_array($decoded)) {
                $envelopeCode = isset($decoded["error"]["code"]) && \is_string($decoded["error"]["code"])
                    ? $decoded["error"]["code"]
                    : null;
                if ($envelopeCode === "site_purging") {
                    $decoded = ["was_accepted" => true, "already_purging" => true];
                    $alreadyPurging = true;
                }
            }
            if (!$alreadyPurging && ($response->getStatus() < 200 || $response->getStatus() >= 300)) {
                $envelope = \is_array($decoded) && isset($decoded["error"]["code"])
                    && \is_string($decoded["error"]["code"])
                        ? $decoded["error"]["code"]
                        : "api_error";
                \wp_send_json_error([
                    "error" => $envelope,
                    "status" => $response->getStatus()
                ]);
                return;
            }
            if (!\is_array($decoded)) {
                \wp_send_json_error(["error" => "api_response_invalid"]);
                return;
            }
            if (isset($decoded["was_accepted"]) && $decoded["was_accepted"] === true) {
                                                                      
                                                                            
                                                                             
                                
                $this->clearEngineTransients();
                $cleared = (new Indexing_Factory())->makeBulkIndexer()->requeueAfterPurge();
                if (!$cleared) {
                    (new Diagnostics_Factory())->makeStore()->recordError(
                        "purge_receipts_not_cleared",
                        "site purge: requested, but this site's indexed-hash receipts could not all be "
                            . "cleared; some posts may not be sent again. Turn semantic features on and "
                            . "press Reindex everything.",
                        \gmdate("c")
                    );
                    \wp_send_json_error([
                        "error" => "purge_receipts_not_cleared",
                        "message" => "Purge requested. This site's record of what was indexed could "
                            . "not be fully cleared, so some posts may not be sent again. To index them "
                            . "again, turn semantic features on and use Reindex everything.",
                    ]);
                    return;
                }
                if ($alreadyPurging) {
                    \wp_send_json_success([
                        "message" => "Site data purge is already in progress. Wait for completion."
                    ]);
                    return;
                }
                                                                            
                                                                                
                                     
                                                                               
                                                        
                $purgeMessage = "Purge requested. This site's record of what was indexed was cleared.";
                if (\function_exists("wp_using_ext_object_cache") && \wp_using_ext_object_cache()) {
                    $purgeMessage .= " (External object cache detected — cached engine replies "
                        . "and dedup entries are stored outside the database, could not be "
                        . "enumerated, and will expire via TTL within 24 hours. Until then this "
                        . "site may serve pre-purge answers.)";
                }
                \wp_send_json_success(["message" => $purgeMessage]);
                return;
            }
            $errorCode = isset($decoded["error"]["code"]) && \is_string($decoded["error"]["code"])
                ? $decoded["error"]["code"]
                : "unknown";
            \wp_send_json_error(["error" => $errorCode]);
        });

        \add_action("wp_ajax_sole_engine_refresh_error_log", function (): void {
            if (!\current_user_can("manage_options")) {
                \wp_send_json_error(["error" => "forbidden"], 403);
                return;
            }
            \check_ajax_referer("sole_engine_refresh_error_log", "_wpnonce");
            $diagnostics = new Diagnostics_Factory();
            $store = $diagnostics->makeStore();
            $log = $store->getErrorLog();
            \wp_send_json_success(["log" => $this->formatErrorLogLines($log)]);
        });

        \add_action("wp_ajax_sole_engine_reset_caller_credits", function (): void {
            if (!\current_user_can("manage_options")) {
                \wp_send_json_error(["error" => "forbidden"], 403);
                return;
            }
            \check_ajax_referer("sole_engine_diagnostics", "_wpnonce");
            $diagnostics = new Diagnostics_Factory();
            $store = $diagnostics->makeStore();
            $store->resetCallerCredits();
            \wp_send_json_success(["message" => "Local per-caller usage records reset."]);
        });

        \add_action("wp_ajax_sole_engine_clear_cache", function (): void {
            if (!\current_user_can("manage_options")) {
                \wp_send_json_error(["error" => "forbidden"], 403);
                return;
            }
            \check_ajax_referer("sole_engine_diagnostics", "_wpnonce");
            $deleted = $this->clearEngineTransients();
            $message = "Cache cleared. " . $deleted . " entries deleted.";
            if (\function_exists("wp_using_ext_object_cache") && \wp_using_ext_object_cache()) {
                                                                             
                                                                      
                                                                      
                $message .= " (External object cache detected — entries stored only in the object cache will expire via TTL.)";
            }
            \wp_send_json_success(["message" => $message]);
        });
    }

    public function renderHealthTable(): void {
        $diagnostics = new Diagnostics_Factory();
        $store = $diagnostics->makeStore();
        $lastHealthStatus = $store->getLastHealthStatus();
        $lastHealthAt = $store->getLastHealthAt();
        echo "<table class=\"widefat striped\">";
        echo "<tbody>";
        echo "<tr><th>Engine service health</th><td id=\"sole_engine_health_status\">" . \esc_html($lastHealthStatus ?? "unknown") . " <span class=\"description\">(does not verify the saved user key)</span></td></tr>";
        echo "<tr><th>Health checked at</th><td id=\"sole_engine_health_checked_at\">" . \esc_html($lastHealthAt ?? "never") . "</td></tr>";
        echo "</tbody>";
        echo "</table>";
    }

    public function renderSummary(): void {
        $summary = $this->makeOwnerReader()->read()->getField("sole_engine_diagnostics_summary");
        echo "<p id=\"sole_engine_diagnostics_summary\" data-fallback-summary=\""
            . \esc_attr(Routines_DiagnosticsSummary::FALLBACK) . "\">" . \esc_html($summary) . "</p>";
    }

    public function renderAccountTable(): void {
        $reading = $this->makeOwnerReader()->read();
        echo "<table class=\"widefat striped\">";
        echo "<tbody>";
        echo "<tr><th>Account status</th><td id=\"sole_engine_account_status\">" . \esc_html($reading->getField("sole_engine_account_status")) . "</td></tr>";
        echo "<tr><th>Account checked at</th><td id=\"sole_engine_account_checked_at\">" . \esc_html($reading->getField("sole_engine_account_checked_at")) . "</td></tr>";
        echo "<tr><th>Quota used</th><td id=\"sole_engine_quota_used\">" . \esc_html($reading->getField("sole_engine_quota_used")) . "</td></tr>";
        echo "<tr><th>Quota usage</th><td id=\"sole_engine_quota_usage\">" . \esc_html($reading->getField("sole_engine_quota_usage")) . "</td></tr>";
        echo "</tbody>";
        echo "</table>";
    }

    private function readSummary(): string {
        return $this->makeOwnerReader()->read()->getField("sole_engine_diagnostics_summary");
    }

    private function makeOwnerReader(): Routines_OwnerReaderInterface {
        return new Routines_OwnerReader(
            (new Config_Factory())->makeStore(),
            (new Diagnostics_Factory())->makeStore()
        );
    }

    public function renderDiagnosticsTable(): void {
        $missingEndpoint = new \stdClass();
        $endpoint = \get_option("sole_engine_endpoint", $missingEndpoint);
        $debugMode = \get_option("sole_engine_debug_mode");
        $reading = $this->makeOwnerReader()->read();
        $endpointStatus = "default";
        if (\is_string($debugMode) && \trim($debugMode) === "1") {
            if ($endpoint !== $missingEndpoint) {
                $endpointStatus = match ((new Config_Factory())->makeEndpointPolicy()->classify($endpoint)) {
                    Config_EndpointVerdict::DEFAULT => "default",
                    Config_EndpointVerdict::VALID => "custom",
                    Config_EndpointVerdict::INVALID => "invalid/blocked",
                };
            }
        }

        echo "<table class=\"widefat striped\">";
        echo "<tbody>";
        echo "<tr><th>Endpoint</th><td>" . \esc_html($endpointStatus) . "</td></tr>";
        echo "<tr><th>Saved user key</th><td id=\"sole_engine_key_label\">" . \esc_html($reading->getField("sole_engine_key_label")) . "</td></tr>";
        echo "<tr><th>Credential action</th><td id=\"sole_engine_key_action\">" . \esc_html($reading->getField("sole_engine_key_action")) . "</td></tr>";
        echo "<tr><th>Saved key accepted by API at</th><td id=\"sole_engine_key_accepted_at\">" . \esc_html($reading->getField("sole_engine_key_accepted_at")) . "</td></tr>";
        echo "<tr><th>Last error</th><td id=\"sole_engine_key_last_error\">" . \esc_html($reading->getField("sole_engine_key_last_error")) . "</td></tr>";
        echo "<tr><th>Last error at</th><td id=\"sole_engine_key_last_error_at\">" . \esc_html($reading->getField("sole_engine_key_last_error_at")) . "</td></tr>";
        echo "</tbody>";
        echo "</table>";
    }

    public function renderErrorLog(): void {
        $diagnostics = new Diagnostics_Factory();
        $store = $diagnostics->makeStore();
        $log = $store->getErrorLog();
        $lines = $this->formatErrorLogLines($log);
        echo "<textarea readonly rows=\"12\" id=\"sole_engine_error_log\" style=\"width:100%;font-family:monospace;font-size:12px;\">";
        echo \esc_textarea($lines);
        echo "</textarea>";
        echo "<div style=\"margin-top:8px;\">";
        echo "<button type=\"button\" class=\"button\" id=\"sole_engine_refresh_error_log\">Refresh</button>";
        echo "</div>";
                                                               
    }

    private function formatErrorLogLines(array $log): string {
        $lines = "";
        foreach ($log as $entry) {
            $timestamp = isset($entry["timestamp"]) && \is_string($entry["timestamp"]) ? $entry["timestamp"] : "";
            $code = isset($entry["code"]) && \is_string($entry["code"]) ? $entry["code"] : "";
            $context = isset($entry["context"]) && \is_string($entry["context"]) ? $entry["context"] : "";
            $lines .= $timestamp . "  " . $code . "  " . $context . "\n";
        }
        return $lines;
    }

    public function renderCallerCreditsTable(): void {
        $diagnostics = new Diagnostics_Factory();
        $store = $diagnostics->makeStore();
        $credits = $store->getCallerCredits();
        echo "<div id=\"sole_engine_caller_credits_wrap\">";
        if (\count($credits) === 0) {
            echo "<p>No usage recorded.</p>";
        } else {
            echo "<table class=\"widefat striped\" style=\"max-width:500px;\">";
            echo "<thead><tr><th>Caller</th><th>Reported usage</th></tr></thead>";
            echo "<tbody>";
            foreach ($credits as $caller => $total) {
                echo "<tr><td>" . \esc_html((string) $caller) . "</td><td>" . \esc_html((string) $total) . "</td></tr>";
            }
            echo "</tbody>";
            echo "</table>";
        }
        echo "</div>";
        echo "<div style=\"margin-top:8px;\">";
        echo "<button type=\"button\" class=\"button\" id=\"sole_engine_reset_caller_credits\">Reset</button>";
        echo "<span id=\"sole_engine_caller_credits_result\" style=\"margin-left:8px;\"></span>";
        echo "</div>";
    }

    private function decodeJson(Http_ResponseInterface $response): ?array {
        if ($response->getError() !== null) {
            return null;
        }
        $decoded = \json_decode($response->getBody(), true);
        return \is_array($decoded) ? $decoded : null;
    }

                                              
    private function readErrorCode(array $decoded): string {
        $code = $decoded["error"]["code"] ?? null;
        return \is_string($code) && $code !== "" ? $code : "api_response_invalid";
    }

    private function diagnosticErrorMessage(string $code): string {
        return match ($code) {
            "user_key_invalid" => "The saved Engine key was rejected. Replace it and verify again.",
            "quota_exceeded" => "Maybe the quota is exhausted? Try again later.",
            "network_error" => "The Engine could not be reached. Check connectivity and the endpoint.",
            "account_disabled" => "The Engine account is disabled. Contact SOLE support.",
            "rate_limited" => "The Engine is receiving too many requests. Wait and try again.",
            "engine_internal", "provider_error" => "The Engine could not complete the check. Try again shortly.",
            default => "The Engine returned a malformed response. Check connectivity and the endpoint.",
        };
    }

                                                                             
                                                                             
                                                                             
                                                                       
    public function renderPurgeSection(): void {
        echo "<h3 style=\"margin-top:16px;\">Purge site data</h3>";
        echo "<div>";
        $target = $this->readPurgeTarget();
        if ($target === null) {
            echo "<p class=\"description\">A purge needs a saved user key and a valid Engine endpoint.</p>";
            echo "</div>";
            return;
        }
        $statements = [
            "Asks the Engine at " . $target->getBase() . " to delete the indexed content and task history "
                . "it holds under your account for the site address (" . $target->getSiteId() . "). "
                . "Data under another site address, another account or another Engine address is not covered.",
            "While semantic features are on, published content without a password can be sent again for "
                . "indexing. Turning them off first stops new indexing from starting; work already under way "
                . "may still finish. Before changing the site address, account or Engine address: turn them "
                . "off, purge, then make the change.",
            "Sole Engine features will be unavailable for at least 1 minute while the purge completes. "
                . "Dependent plugins may show errors during this time.",
        ];
        $confirmation = \implode("\n\n", $statements) . "\n\nContinue?";
        echo "<button type=\"button\" class=\"button\" id=\"sole_engine_purge_site\" style=\"color:#b32d2e;\""
            . " data-target=\"" . \esc_attr($target->getBinding()) . "\""
            . " data-confirm=\"" . \esc_attr(self::keepAsWritten($confirmation)) . "\">Purge All Site Data</button>";
        echo "<span id=\"sole_engine_purge_spinner\" style=\"display:none;margin-left:8px;\">Purging...</span>";
        echo "<span id=\"sole_engine_purge_result\" style=\"margin-left:8px;\"></span>";
        foreach ($statements as $statement) {
            echo "<p class=\"description\">" . \esc_html(self::keepAsWritten($statement)) . "</p>";
        }
        echo "</div>";
    }

                                                                               
                                                                               
                       
    private static function keepAsWritten(string $text): string {
        return \str_replace("&", "&amp;", $text);
    }

                                                                             
                                                                            
                             
    private function readPurgeTarget(): ?Routines_PurgeTargetInterface {
        $store = (new Config_Factory())->makeStore();
        $endpoint = $store->getEndpoint();
        $userKey = $store->getUserKey();
        if ($endpoint === null || $userKey === null) {
            return null;
        }
        return new Routines_PurgeTarget(
            \rtrim($endpoint, "/"),
            (new Engine_SiteIdResolver())->resolve(\home_url()),
            $userKey
        );
    }

                                                                             
                                                                            
                                                                            
                                                                     
    private function clearEngineTransients(): int {
        global $wpdb;
        $prefixes = [
            "sole_engine_job_hash_",
            "sole_engine_job_id_",
            "sole_engine_job_reply_",
            "sole_engine_submit_error_",
        ];
        $deleted = 0;
        foreach ($prefixes as $prefix) {
            $rows = $wpdb->get_col(
                $wpdb->prepare(
                    "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s",
                    $wpdb->esc_like("_transient_" . $prefix) . "%"
                )
            );
            foreach ($rows as $optionName) {
                if (\is_string($optionName) && \str_starts_with($optionName, "_transient_")) {
                    $key = \substr($optionName, \strlen("_transient_"));
                    if (\delete_transient($key)) {
                        $deleted++;
                    }
                }
            }
            $wpdb->query(
                $wpdb->prepare(
                    "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
                    $wpdb->esc_like("_transient_" . $prefix) . "%",
                    $wpdb->esc_like("_transient_timeout_" . $prefix) . "%"
                )
            );
        }
        return $deleted;
    }
}

   
                                                   
   
final class Routines_AdminSettings implements Routines_RoutineInterface {
    private const MENU_SLUG = SOLE_ENGINE_ADMIN_MENU_SLUG;
    private const SETTINGS_GROUP = "sole_engine_wp_settings_group";
    private const SETTINGS_PAGE = "sole_engine_wp_settings_page";
                                                                     
    private const STOPPED_LIST_LIMIT = 10;
    private const ADMIN_ASSET_VERSION = "1.0.2";
                                                                           
                                                                               
                                                                               
                                                                              
                                                                               
                                                                             
                                                                          
                                              
    private const NARROW_SCREEN_CSS = "@media (max-width:600px){"
        . "#sole_engine_tab_diagnostics table td{overflow-wrap:anywhere}"
        . "#sole_engine_tab_diagnostics .sole-engine-tests thead"
        . "{position:absolute;width:1px;height:1px;overflow:hidden;clip-path:inset(50%);white-space:nowrap}"
        . "#sole_engine_tab_diagnostics .sole-engine-tests tbody tr{display:grid;grid-template-columns:1fr auto auto;align-items:center}"
        . "#sole_engine_tab_diagnostics .sole-engine-tests td:nth-child(1){grid-column:1;grid-row:1;font-weight:600}"
        . "#sole_engine_tab_diagnostics .sole-engine-tests td:nth-child(3){grid-column:2;grid-row:1}"
        . "#sole_engine_tab_diagnostics .sole-engine-tests td:nth-child(5){grid-column:3;grid-row:1}"
        . "#sole_engine_tab_diagnostics .sole-engine-tests td:nth-child(2),"
        . "#sole_engine_tab_diagnostics .sole-engine-tests td:nth-child(4){grid-column:1/-1}"
        . "}";

    public function execute(): void {
        \add_action("admin_init", function (): void {
            \register_setting(
                self::SETTINGS_GROUP,
                "sole_engine_endpoint",
                [
                    "type" => "string",
                    "sanitize_callback" => function ($value): mixed {
                        $policy = (new Config_Factory())->makeEndpointPolicy();
                        $verdict = $policy->classify($value);
                        $missing = new \stdClass();
                        $prior = \get_option("sole_engine_endpoint", $missing);
                        $priorVerdict = $prior === $missing
                            ? Config_EndpointVerdict::DEFAULT
                            : $policy->classify($prior);
                        $reportInvalid = static function (): void {
                            global $wp_settings_errors;

                            if (\is_array($wp_settings_errors)) {
                                foreach ($wp_settings_errors as $error) {
                                    if (($error["setting"] ?? null) === "sole_engine_endpoint"
                                        && ($error["code"] ?? null) === "sole_engine_endpoint_invalid") {
                                        return;
                                    }
                                }
                            }
                            \add_settings_error(
                                "sole_engine_endpoint",
                                "sole_engine_endpoint_invalid",
                                "The custom endpoint is invalid. Enable Debug mode to reveal the field, correct it, then disable Debug mode and save again.",
                                "error"
                            );
                        };

                                                                              
                                                                                
                                                                                
                        if ($priorVerdict === Config_EndpointVerdict::INVALID) {
                            if ((!\is_string($prior) || \preg_match('//u', $prior) !== 1)
                                && $verdict === Config_EndpointVerdict::DEFAULT) {
                                $reportInvalid();
                                return $prior;
                            }
                            if (\is_string($prior) && \is_string($value)
                                && \trim($prior) === \trim($value)) {
                                $reportInvalid();
                                return $prior;
                            }
                        }

                        if ($verdict === Config_EndpointVerdict::VALID) {
                            return $value;
                        }
                        if ($verdict === Config_EndpointVerdict::DEFAULT) {
                            return "";
                        }

                        $reportInvalid();
                        return $prior === $missing ? "" : $prior;
                    },
                    "default" => "",
                    "show_in_rest" => false
                ]
            );

            \register_setting(
                self::SETTINGS_GROUP,
                "sole_engine_debug_mode",
                [
                    "type" => "boolean",
                    "sanitize_callback" => function ($value): string {
                        if (\is_string($value)) {
                            return \trim($value) === "1" ? "1" : "0";
                        }
                        return $value ? "1" : "0";
                    },
                    "default" => "0",
                    "show_in_rest" => false
                ]
            );

            \register_setting(
                self::SETTINGS_GROUP,
                "sole_engine_user_key",
                [
                    "type" => "string",
                    "sanitize_callback" => function ($value): string {
                        if (!\is_string($value)) {
                            return "";
                        }
                        return \trim($value);
                    },
                    "default" => "",
                    "show_in_rest" => false
                ]
            );

            \register_setting(
                self::SETTINGS_GROUP,
                "sole_engine_retry_attempts",
                [
                    "type" => "integer",
                    "sanitize_callback" => function ($value): int {
                        if (!\is_numeric($value)) {
                            return 3;
                        }
                        $intValue = (int) $value;
                        if ($intValue < 1) {
                            return 1;
                        }
                        if ($intValue > 5) {
                            return 5;
                        }
                        return $intValue;
                    },
                    "default" => 3,
                    "show_in_rest" => false
                ]
            );

            \register_setting(
                self::SETTINGS_GROUP,
                "sole_engine_semantic_enabled",
                [
                    "type" => "boolean",
                    "sanitize_callback" => function ($value): string {
                        if (\is_string($value)) {
                            return \trim($value) === "1" ? "1" : "0";
                        }
                        return $value ? "1" : "0";
                    },
                    "default" => "1",
                    "show_in_rest" => false
                ]
            );

            \register_setting(
                self::SETTINGS_GROUP,
                "sole_engine_sync_timeout",
                [
                    "type" => "integer",
                                                                               
                                                                               
                    "sanitize_callback" => function ($value): int {
                        if (!\is_numeric($value)) {
                            return Config_Store::SYNC_TIMEOUT_DEFAULT;
                        }
                        $intValue = (int) $value;
                        if ($intValue < Config_Store::SYNC_TIMEOUT_MIN) {
                            return Config_Store::SYNC_TIMEOUT_MIN;
                        }
                        if ($intValue > Config_Store::SYNC_TIMEOUT_CEILING) {
                            return Config_Store::SYNC_TIMEOUT_CEILING;
                        }
                        return $intValue;
                    },
                    "default" => Config_Store::SYNC_TIMEOUT_DEFAULT,
                    "show_in_rest" => false
                ]
            );

            \register_setting(
                self::SETTINGS_GROUP,
                "sole_engine_wp_provider_enabled",
                [
                    "type" => "boolean",
                    "sanitize_callback" => function ($value): string {
                        if (\is_string($value)) {
                            return \trim($value) === "1" ? "1" : "0";
                        }
                        return $value ? "1" : "0";
                    },
                    "default" => "1",
                    "show_in_rest" => false
                ]
            );

            \register_setting(
                self::SETTINGS_GROUP,
                "sole_engine_wp_front_end_allowed",
                [
                    "type" => "boolean",
                    "sanitize_callback" => function ($value): string {
                        if (\is_string($value)) {
                            return \trim($value) === "1" ? "1" : "0";
                        }
                        return $value ? "1" : "0";
                    },
                    "default" => "1",
                    "show_in_rest" => false
                ]
            );

            /*
             * WPORG-REVIEWER-NOTE:
             * Caller identifiers are exact public contract values used for advisory blocking. This callback trims whitespace around each entry and removes empty entries; sanitize_key() would change or collapse distinct configured identifiers, causing the strict runtime comparison to block the wrong caller or fail to match the intended caller.
             */
            \register_setting(
                self::SETTINGS_GROUP,
                "sole_engine_caller_blocklist",
                [
                    "type" => "array",
                    "sanitize_callback" => function ($value): array {
                        if (\is_array($value)) {
                            $slugs = \array_map("trim", \array_map("strval", $value));
                        } elseif (\is_string($value)) {
                            $slugs = \array_map("trim", \explode(",", $value));
                        } else {
                            return [];
                        }
                        return \array_values(\array_filter($slugs, function (string $s): bool {
                            return $s !== "";
                        }));
                    },
                    "default" => [],
                    "show_in_rest" => false
                ]
            );

            \add_settings_section(
                "sole_engine_main_section",
                "Sole Engine Settings",
                function (): void {
                    echo "<p>Configure the Sole Engine connection for this site.</p>";
                },
                self::SETTINGS_PAGE
            );
        });

        \add_action("admin_menu", function (): void {
            $hookSuffix = \add_options_page(
                "Sole Engine",
                "Sole Engine",
                "manage_options",
                self::MENU_SLUG,
                [$this, "renderPage"]
            );
            if (\is_string($hookSuffix) && $hookSuffix !== "") {
                \add_action("admin_enqueue_scripts", function (string $pageHook) use ($hookSuffix): void {
                    if ($pageHook !== $hookSuffix) {
                        return;
                    }
                    $handle = "sole-engine-admin";
                    \wp_register_script(
                        $handle,
                        \plugins_url("admin.js", __FILE__),
                        ["jquery"],
                        self::ADMIN_ASSET_VERSION,
                        true
                    );
                    $data = [
                        "ajaxUrl" => \admin_url("admin-ajax.php"),
                        "errorTtl" => $this->buildErrorTtlMap(),
                        "errorLogNonce" => \wp_create_nonce("sole_engine_refresh_error_log"),
                    ];
                    \wp_add_inline_script(
                        $handle,
                        "window.soleEngineAdminSettings = " . \wp_json_encode(
                            $data,
                            JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
                        ) . ";",
                        "before"
                    );
                    \wp_enqueue_script($handle);
                    \wp_register_style($handle, false, [], self::ADMIN_ASSET_VERSION);
                    \wp_add_inline_style($handle, self::NARROW_SCREEN_CSS);
                    \wp_enqueue_style($handle);
                });
                \do_action("sole_engine_settings_page_registered", $hookSuffix);
            }
        });
    }

       
                                                                           
                                   
      
                                                                             
                                                                            
                                                                             
                                      
      
                                
       
    private function buildErrorTtlMap(): array {
        $resolver = new Engine_ErrorTtlResolver();
        $codes = [
            "site_purging", "caller_blocked", "semantic_disabled",
            "user_key_invalid", "account_disabled", "network_error",
            "rate_limited", "provider_unavailable", "provider_error",
            "engine_internal", "config_missing", "quota_exceeded",
            "invalid_payload", "index_invalid", "api_response_invalid",
            "job_not_found", "task_unsupported",
        ];
        $map = [];
        foreach ($codes as $code) {
            $map[$code] = $resolver->getTtlForError($code);
        }
        return $map;
    }

    public function renderPage(): void {
        if (!\current_user_can("manage_options")) {
            return;
        }
        echo '<div class="wrap">';
        echo "<h1>Sole Engine</h1>";
        echo '<h2 class="nav-tab-wrapper" id="sole_engine_tabs">';
        echo '<a href="#console" class="nav-tab nav-tab-active" data-tab="console">Console</a>';
        echo '<a href="#diagnostics" class="nav-tab" data-tab="diagnostics">Diagnostics</a>';
        echo '</h2>';
        echo '<div id="sole_engine_tab_console" class="sole-engine-tab-panel">';
        echo '<form method="post" action="options.php">';
        \settings_fields(self::SETTINGS_GROUP);
        \do_settings_sections(self::SETTINGS_PAGE);

        $userKey = \get_option("sole_engine_user_key");
        if (!\is_string($userKey)) {
            $userKey = "";
        }
        $debugMode = \get_option("sole_engine_debug_mode");
        $debugModeValue = "0";
        if (\is_string($debugMode)) {
            $debugModeValue = \trim($debugMode) === "1" ? "1" : "0";
        } elseif (\is_numeric($debugMode)) {
            $debugModeValue = ((int) $debugMode) === 1 ? "1" : "0";
        } elseif ($debugMode) {
            $debugModeValue = "1";
        }
        $endpointValue = \get_option("sole_engine_endpoint");
        if (!\is_string($endpointValue) || \preg_match('//u', $endpointValue) !== 1) {
            $endpointValue = "";
        }
        $retryAttempts = \get_option("sole_engine_retry_attempts");
        if (!\is_numeric($retryAttempts)) {
            $retryAttempts = 3;
        }
        $syncTimeout = \get_option("sole_engine_sync_timeout");
        if (!\is_numeric($syncTimeout)) {
            $syncTimeout = Config_Store::SYNC_TIMEOUT_DEFAULT;
        }
                                                                                 
                                                                                
                                                                        
        $maxExecHint = \function_exists("ini_get") ? (int) \ini_get("max_execution_time") : 0;
        $wpProviderEnabled = \get_option("sole_engine_wp_provider_enabled");
        $wpProviderEnabledValue = $wpProviderEnabled === "0" ? "0" : "1";
        $frontEndAllowed = \get_option("sole_engine_wp_front_end_allowed");
        $frontEndAllowedValue = $frontEndAllowed === "0" ? "0" : "1";
        $semanticEnabled = \get_option("sole_engine_semantic_enabled");
        $semanticEnabledValue = "1";
        if ($semanticEnabled === "0") {
            $semanticEnabledValue = "0";
        }
        $callerBlocklist = \get_option("sole_engine_caller_blocklist");
        $callerBlocklistValue = \is_array($callerBlocklist) ? \implode(", ", $callerBlocklist) : "";

        echo '<table class="form-table" role="presentation">';
        echo "<tr>";
        echo '<th scope="row"><label for="sole_engine_user_key">Engine User Key</label></th>';
        echo "<td>";
        echo '<input type="text" name="sole_engine_user_key" id="sole_engine_user_key" value="' .
            \esc_attr($userKey) .
            '" class="regular-text" />';
        echo "<p class=\"description\">Keep this key private. It authenticates requests to the engine.</p>";
        echo "<p class=\"description\">While semantic features are on (the default; see Advanced settings), published content without a password is sent to the Engine for indexing.</p>";
        echo '<p class="description">Create or manage a key in <a href="' .
            \esc_url("https://account.sole.computer/") .
            '">' .
            \esc_html("your SOLE account") .
            '</a>. Copy the full key when it is created, keep it private, paste it into Engine User Key, and choose Save Settings.</p>';
        echo "<p class=\"description\">After saving, this settings page automatically checks Account Status. Open Diagnostics and confirm <code>Saved user key</code> shows <code>verified — accepted by API</code>. To force another check at any time, choose Refresh Account Status; a successful forced check immediately says <code>Saved key accepted by API.</code></p>";
        echo "<p class=\"description\">If the key is rejected, create a replacement in your SOLE account, replace and save it here, refresh Account Status again, and revoke keys you no longer use.</p>";
        echo "<p class=\"description\">Submit calls may return cached job ids or results when inputs match recent requests.</p>";
        echo "</td>";
        echo "</tr>";
        echo "</table>";

        echo "<details style=\"margin-top:16px;\">";
        echo "<summary><strong>Advanced settings</strong></summary>";
        echo '<table class="form-table" role="presentation" style="margin-top:8px;">';
        echo "<tr>";
        echo "<th scope=\"row\"><label for=\"sole_engine_retry_attempts\">Total attempts</label></th>";
        echo "<td>";
        echo '<input type="number" min="1" max="5" name="sole_engine_retry_attempts" id="sole_engine_retry_attempts" value="' .
            \esc_attr((string) $retryAttempts) .
            '" class="small-text" />';
        echo "<p class=\"description\">Total number of attempts per request. Applies only to transient network or provider failures. Content sent to be indexed is not retried within the request.</p>";
        echo "</td>";
        echo "</tr>";
        echo "<tr>";
        echo "<th scope=\"row\"><label for=\"sole_engine_sync_timeout\">AI provider response timeout</label></th>";
        echo "<td>";
        echo '<input type="number" min="' . \esc_attr((string) Config_Store::SYNC_TIMEOUT_MIN) . '" max="' . \esc_attr((string) Config_Store::SYNC_TIMEOUT_CEILING) . '" name="sole_engine_sync_timeout" id="sole_engine_sync_timeout" value="' .
            \esc_attr((string) $syncTimeout) .
            '" class="small-text" /> seconds';
        echo "<p class=\"description\">How long the WordPress 7 AI Client provider waits for an inline answer before giving up. Only the WP AI Client surface is affected; plugins that call the engine directly use the asynchronous path and are unaffected.</p>";
        if ($maxExecHint > 0) {
            echo "<p class=\"description\">Your server reports PHP <code>max_execution_time</code> = " . \esc_html((string) $maxExecHint) . " seconds. Set this at or below your host's request timeout.</p>";
        } else {
            echo "<p class=\"description\">Your server reports no PHP <code>max_execution_time</code> limit; your web server's gateway timeout is the real ceiling and is not visible here.</p>";
        }
        echo "</td>";
        echo "</tr>";
        echo "<tr>";
        echo "<th scope=\"row\"><label for=\"sole_engine_wp_provider_enabled\">WordPress AI Client provider</label></th>";
        echo "<td>";
        echo "<label>";
        echo '<input type="checkbox" name="sole_engine_wp_provider_enabled" id="sole_engine_wp_provider_enabled" value="1" ' .
            \checked("1", $wpProviderEnabledValue, false) .
            " />";
        echo "Register SOLE as an AI provider for WordPress 7";
        echo "</label>";
        echo "<p class=\"description\">When enabled (and running on WordPress 7+), other plugins and the block editor can use SOLE through WordPress's native AI Client. Disable to stop registering the provider entirely.</p>";
        echo "</td>";
        echo "</tr>";
        echo "<tr>";
        echo "<th scope=\"row\"><label for=\"sole_engine_wp_front_end_allowed\">Allow on front-end requests</label></th>";
        echo "<td>";
        echo "<label>";
        echo '<input type="checkbox" name="sole_engine_wp_front_end_allowed" id="sole_engine_wp_front_end_allowed" value="1" ' .
            \checked("1", $frontEndAllowedValue, false) .
            " />";
        echo "Allow the AI Client provider to run during front-end page requests";
        echo "</label>";
        echo "<p class=\"description\">Affects only the WordPress AI Client provider surface. When enabled (the default), a synchronous AI call may run while a visitor is loading a page &mdash; which can block that page render for up to the response timeout above. Turn this off to confine the provider to admin, REST, cron, and AJAX requests and protect front-end page-load performance.</p>";
        echo "</td>";
        echo "</tr>";
        echo "<tr>";
        echo "<th scope=\"row\"><label for=\"sole_engine_semantic_enabled\">Semantic features</label></th>";
        echo "<td>";
        echo "<label>";
        echo '<input type="checkbox" name="sole_engine_semantic_enabled" id="sole_engine_semantic_enabled" value="1" ' .
            \checked("1", $semanticEnabledValue, false) .
            " />";
        echo "Enable semantic features (relevance, search)";
        echo "</label>";
        echo "<p class=\"description\">Semantic features allow plugins to compare content similarity and search across your site.</p>";
        echo "<p class=\"description\">When enabled, published content without a password is sent to the Engine for semantic indexing. Turning this off does not delete what the Engine already holds.</p>";
        echo "<p class=\"description\"><strong>Note:</strong> Disabling this will break any dependent plugins that rely on semantic search or relevance features. LLM features (chat, translate, summary) remain available.</p>";
        echo "</td>";
        echo "</tr>";
        echo "<tr>";
        echo '<th scope="row"><label for="sole_engine_caller_blocklist">Blocked callers</label></th>';
        echo "<td>";
        echo '<input type="text" name="sole_engine_caller_blocklist" id="sole_engine_caller_blocklist" value="' .
            \esc_attr($callerBlocklistValue) .
            '" class="regular-text" />';
        echo "<p class=\"description\">Comma-separated caller IDs (e.g. <code>bad-plugin, another-plugin</code>).</p>";
        echo "<p class=\"description\">A call that identifies itself with a listed ID is refused with <code>caller_blocked</code>. IDs are self-reported, and all WordPress AI Client calls share one, <code>wp_ai_client</code>. Leave empty to refuse none.</p>";
        echo "</td>";
        echo "</tr>";
        echo "<tr>";
        echo "<th scope=\"row\"><label for=\"sole_engine_debug_mode\">Debug mode</label></th>";
        echo "<td>";
        echo '<label>';
        echo '<input type="checkbox" name="sole_engine_debug_mode" id="sole_engine_debug_mode" value="1" ' .
            \checked("1", $debugModeValue, false) .
            " />";
        echo "Enable diagnostics and advanced overrides.";
        echo "</label>";
        echo "<p class=\"description\">Debug mode is for local testing only. Do not change it on production sites.</p>";
        echo "</td>";
        echo "</tr>";
        $endpointStyle = $debugModeValue === "1" ? "" : "display:none;";
        echo "<tr id=\"sole_engine_endpoint_row\" style=\"" . \esc_attr($endpointStyle) . "\">";
        echo "<th scope=\"row\"><label for=\"sole_engine_endpoint\">Custom endpoint</label></th>";
        echo "<td>";
        echo '<input type="text" name="sole_engine_endpoint" id="sole_engine_endpoint" value="' .
            \esc_attr($endpointValue) .
            '" class="regular-text" />';
        echo "<p class=\"description\">For local testing only. Leave blank to use the default engine.</p>";
        echo "</td>";
        echo "</tr>";
        echo "</table>";
        echo "</details>";
        echo "<div id=\"sole_engine_save_bar\" style=\"position:sticky;bottom:0;background:#fff;border-top:1px solid #ccd0d4;padding:4px 0;margin-top:12px;text-align:center;\">";
        \submit_button("Save Settings", "primary", "submit", true, ["id" => "sole_engine_save_button"]);
        echo "<div id=\"sole_engine_save_note\" style=\"color:#b32d2e;display:none;margin-top:6px;\">";
        echo "Changes are not saved until you click Save Settings.";
        echo "</div>";
        echo "</div>";
        echo "</form>";
        $console = new Routines_AdminConsole();
        $console->renderConsole();
        echo "</div>";
        echo '<div id="sole_engine_tab_diagnostics" class="sole-engine-tab-panel" style="display:none;">';
        $diagnosticsNonce = \wp_create_nonce("sole_engine_diagnostics");
        echo "<input type=\"hidden\" id=\"sole_engine_diagnostics_nonce\" value=\"" . \esc_attr($diagnosticsNonce) . "\" />";
        $diagnostics = new Routines_AdminDiagnostics();
        echo "<h2>Diagnostics</h2>";
        $diagnostics->renderSummary();
        echo "<h3>Health</h3>";
        $diagnostics->renderHealthTable();
        echo "<div style=\"margin-top:12px;display:flex;gap:8px;flex-wrap:wrap;\">";
        echo "<button type=\"button\" class=\"button\" id=\"sole_engine_health_check\">Check Health</button>";
        echo "</div>";

        echo "<h3 style=\"margin-top:16px;\">Account</h3>";
        $diagnostics->renderAccountTable();
        echo "<div style=\"margin-top:12px;display:flex;gap:8px;flex-wrap:wrap;\">";
        if ($userKey !== "") {
            echo "<button type=\"button\" class=\"button\" id=\"sole_engine_account_check\">Refresh Account Status</button>";
        }
        echo "<span id=\"sole_engine_account_result\"></span>";
        echo "</div>";

        $testInternal = new Routines_AdminTestInternal();
        $testExternal = new Routines_AdminTestExternal();
        echo "<p class=\"description\">Running tests may use your API quota.</p>";
        echo "<h3 style=\"margin-top:16px;\">Internal Tests</h3>";
        $testInternal->renderTestTable();
        echo "<h3 style=\"margin-top:16px;\">External Tests</h3>";
        $testExternal->renderTestTable();

        echo "<h3 style=\"margin-top:16px;\">Local diagnostics</h3>";
        $diagnostics->renderDiagnosticsTable();
        echo "<h3 style=\"margin-top:16px;\">Per-caller reported usage</h3>";
        $diagnostics->renderCallerCreditsTable();
        echo "<h3 style=\"margin-top:16px;\">Error log</h3>";
        $diagnostics->renderErrorLog();
        echo "<h3 style=\"margin-top:16px;\">Cache management</h3>";
        echo "<div>";
        echo "<button type=\"button\" class=\"button\" id=\"sole_engine_clear_cache\" style=\"color:#b32d2e;\">Clear All Cache</button>";
        echo "<span id=\"sole_engine_clear_cache_spinner\" style=\"display:none;margin-left:8px;\">Clearing...</span>";
        echo "<span id=\"sole_engine_clear_cache_result\" style=\"margin-left:8px;\"></span>";
        echo "<p class=\"description\">Deletes all cached job IDs, replies, and error entries. Use when cached errors are blocking retries.</p>";
        echo "</div>";
        $diagnostics->renderPurgeSection();

        $semanticEnabled = \get_option("sole_engine_semantic_enabled");
        $showContentIndex = !($semanticEnabled === "0");
        if ($showContentIndex) {
            $bulkIndexer = (new Indexing_Factory())->makeBulkIndexer();
                                                                           
                                                                             
                                                                               
            $pendingCount = $bulkIndexer->countPendingPosts();
            $pendingDisplay = $pendingCount === null ? "unknown" : (string) $pendingCount;
            $withdrawalCount = $bulkIndexer->countOwedWithdrawals();
            $withdrawalDisplay = $withdrawalCount === null ? "unknown" : (string) $withdrawalCount;
            $waitingCount = $bulkIndexer->countWaitingPosts();
            $waitingDisplay = $waitingCount === null ? "unknown" : (string) $waitingCount;
            $stoppedCount = $bulkIndexer->countStoppedPosts();
            $stoppedDisplay = $stoppedCount === null ? "unknown" : (string) $stoppedCount;
                                                                               
                                                                     
                                             
            $retryCount = ($waitingCount ?? 0) + ($stoppedCount ?? 0);
            $retryCountKnown = $waitingCount !== null && $stoppedCount !== null;
            $lastBatchRun = $bulkIndexer->getLastBatchRun();
            $cronStale = $bulkIndexer->isCronStale();
            $lastRunDisplay = $lastBatchRun !== null ? \gmdate("Y-m-d H:i:s", (int) $lastBatchRun) . " UTC" : "Never";

            $reindexPoller = (new Indexing_Factory())->makeReindexPoller();
            $lastReindexPoll = $reindexPoller->getLastPoll();
            $lastReindexDisplay = $lastReindexPoll !== null ? \gmdate("Y-m-d H:i:s", (int) $lastReindexPoll) . " UTC" : "Never";

            $spacePoller = (new Indexing_Factory())->makeSpacePoller();
            $spaceIdentity = $spacePoller->getSpaceIdentity();
            $spaceIdentityDisplay = $spaceIdentity !== null ? $spaceIdentity : "Not yet seeded";
            $lastSpacePoll = $spacePoller->getLastPoll();
            $lastSpaceDisplay = $lastSpacePoll !== null ? \gmdate("Y-m-d H:i:s", (int) $lastSpacePoll) . " UTC" : "Never";

            echo "<h3 style=\"margin-top:16px;\">Content Index</h3>";
            echo "<table class=\"widefat striped\" style=\"max-width:500px;\">";
            echo "<tr><td>Posts pending indexing</td><td id=\"sole_engine_index_pending\">" . \esc_html($pendingDisplay) . "</td></tr>";
            echo "<tr><td>Posts waiting to retry after a failure</td><td id=\"sole_engine_index_waiting\">" . \esc_html($waitingDisplay) . "</td></tr>";
            echo "<tr><td>Posts stopped after repeated failures</td><td id=\"sole_engine_index_stopped\">" . \esc_html($stoppedDisplay) . "</td></tr>";
            echo "<tr><td>Protected posts awaiting an accepted delete request</td><td id=\"sole_engine_index_withdrawals\">" . \esc_html($withdrawalDisplay) . "</td></tr>";
            echo "<tr><td>Last batch run</td><td id=\"sole_engine_index_last_run\">" . \esc_html($lastRunDisplay) . "</td></tr>";
            echo "<tr><td>Last reindex poll</td><td>" . \esc_html($lastReindexDisplay) . "</td></tr>";
            echo "<tr><td>Last space poll</td><td>" . \esc_html($lastSpaceDisplay) . "</td></tr>";
            echo "<tr><td>Embedding space</td><td><code style=\"word-break:break-all;\">" . \esc_html($spaceIdentityDisplay) . "</code></td></tr>";
            echo "</table>";
            if (($stoppedCount ?? 0) > 0) {
                                                                                
                $listed = $bulkIndexer->listStoppedPosts(self::STOPPED_LIST_LIMIT);
                echo "<p style=\"margin-bottom:2px;\">Stopped posts:</p><ul id=\"sole_engine_stopped_list\" style=\"margin-top:0;list-style:disc;padding-left:20px;\">";
                foreach ($listed as $stoppedPost) {
                    $title = $stoppedPost->post_title !== "" ? $stoppedPost->post_title : "(no title)";
                    $editLink = \current_user_can("edit_post", $stoppedPost->ID) ? \get_edit_post_link($stoppedPost->ID, "raw") : null;
                    if (\is_string($editLink) && $editLink !== "") {
                        echo "<li><a href=\"" . \esc_url($editLink) . "\">" . \esc_html($title) . "</a></li>";
                    } else {
                        echo "<li>" . \esc_html($title) . "</li>";
                    }
                }
                if ($stoppedCount > \count($listed)) {
                    echo "<li>and " . \esc_html((string) ($stoppedCount - \count($listed))) . " more</li>";
                }
                echo "</ul>";
            }
            if ($cronStale) {
                echo "<div class=\"notice notice-warning inline\" style=\"margin:8px 0;\"><p>The scheduled indexing job has not fired recently (WP-Cron needs site traffic to run). Use the button below to run it manually.</p></div>";
            }
            echo "<div style=\"margin-top:8px;display:flex;gap:8px;flex-wrap:wrap;align-items:center;\">";
            echo "<button type=\"button\" class=\"button\" id=\"sole_engine_index_batch_btn\">Run scheduled job now</button>";
            echo "<button type=\"button\" class=\"button\" id=\"sole_engine_index_refresh_btn\">Refresh Status</button>";
            echo "<button type=\"button\" class=\"button\" id=\"sole_engine_reindex_all_btn\">Reindex everything</button>";
            if ($retryCount > 0) {
                $retryLabel = !$retryCountKnown ? "Try the posts that failed again" : ($retryCount === 1 ? "Try this post again" : "Try these " . \esc_html((string) $retryCount) . " posts again");
                echo "<button type=\"button\" class=\"button\" id=\"sole_engine_retry_stopped_btn\">" . $retryLabel . "</button>";
            }
            echo "<span id=\"sole_engine_index_spinner\" style=\"display:none;margin-left:8px;\">Processing...</span>";
            echo "<span id=\"sole_engine_index_result\" style=\"margin-left:8px;\"></span>";
            echo "</div>";
            echo "<p class=\"description\">Indexes published posts without a password that have not yet been processed. Runs automatically via WP-Cron when semantic features are enabled.</p>";
            echo "<p class=\"description\">\"Reindex everything\" re-embeds the entire site from scratch (every published post without a password). The plugin does this automatically when the engine's embedding model changes; use the button to force it manually. It consumes engine quota proportional to your content. Until a post is sent again, its semantic search results may be reduced.</p>";
            if ($retryCount > 0) {
                echo "<p id=\"sole_engine_retry_help\" class=\"description\">\"Try these posts again\" sends the posts that failed again now, which uses your Engine allowance. A post that already has a matching record is retried at the next daily check, only while the Engine still lists it.</p>";
            }
        }

        echo "</div>";
        echo "</div>";
    }
}

   
                                                                                    
                                                                                          
   
final class Routines_AdminTestExternal implements Routines_RoutineInterface {
    private const MAX_POLL_ATTEMPTS = 5;
    private const POLL_INTERVAL_SECONDS = 2;
    private const TESTS = [
        "llm_access" => "LLM access point returns valid instance",
        "llm_full_flow" => "LLM submit + poll returns text reply",
        "semantic_access" => "Semantic access point returns valid instance; disabled stub rejects with semantic_disabled",
        "semantic_full_flow" => "Semantic submit + poll returns JSON relevance reply",
        "llm_dedup" => "Identical LLM submits return same cached job ID",
        "llm_bad_job" => "Polling non-existent job returns error, not success",
        "ticket_shape" => "Job ticket fields match contract (wasAccepted, getJobId, getError)",
        "semantic_search_flow" => "Semantic search submit + poll returns JSON reply with hits array",
        "caller_blocklist" => "Blocked caller is rejected with caller_blocked error",
        "caller_credits" => "Successful submit records per-caller reported usage",
    ];

    public function execute(): void {
        foreach (self::TESTS as $id => $description) {
            \add_action("wp_ajax_sole_engine_test_external_" . $id, function () use ($id): void {
                if (!\current_user_can("manage_options")) {
                    \wp_send_json_error(["error" => "forbidden"], 403);
                    return;
                }
                \check_ajax_referer("sole_engine_diagnostics", "_wpnonce");
                $method = "run_" . $id;
                $this->$method();
            });
        }
    }

    public function renderTestTable(): void {
        echo "<table class=\"widefat striped sole-engine-tests\" role=\"table\">";
        echo "<thead role=\"rowgroup\"><tr role=\"row\"><th role=\"columnheader\">Test</th><th role=\"columnheader\">Description</th>"
            . "<th role=\"columnheader\" style=\"width:70px;\">Result</th><th role=\"columnheader\">Detail</th>"
            . "<th role=\"columnheader\" style=\"width:50px;\"></th></tr></thead>";
        echo "<tbody role=\"rowgroup\">";
        foreach (self::TESTS as $id => $description) {
            $prefix = "sole_engine_test_external_" . $id;
            echo "<tr role=\"row\" id=\"" . \esc_attr($prefix) . "_row\">";
            echo "<td role=\"cell\">" . \esc_html($id) . "</td>";
            echo "<td role=\"cell\">" . \esc_html($description) . "</td>";
            echo "<td role=\"cell\" id=\"" . \esc_attr($prefix) . "_result\">-</td>";
            echo "<td role=\"cell\" id=\"" . \esc_attr($prefix) . "_detail\" style=\"white-space:pre-wrap;\">-</td>";
            echo "<td role=\"cell\"><button type=\"button\" class=\"button\" id=\"" . \esc_attr($prefix) . "_run\">Run</button></td>";
            echo "</tr>";
        }
        echo "</tbody>";
        echo "</table>";
        echo "<div style=\"margin-top:8px;\">";
        echo "<button type=\"button\" class=\"button\" id=\"sole_engine_run_all_external\" data-category=\"external\" data-test-ids=\"" . \esc_attr(\implode(",", \array_keys(self::TESTS))) . "\">Run All External</button>";
        echo "</div>";
    }

    private function run_llm_access(): void {
        $llm = sole_engine_llm();
        if ($llm instanceof \SoleEngineLLMInterface) {
            \wp_send_json_success(["result" => "pass", "detail" => "sole_engine_llm() returns a valid SoleEngineLLMInterface instance."]);
        } else {
            \wp_send_json_success(["result" => "fail", "detail" => "sole_engine_llm() did not return a SoleEngineLLMInterface."]);
        }
    }

    private function run_llm_full_flow(): void {
        $llm = sole_engine_llm();
        $ticket = $llm->submit("sole-engine-self-test", "chat", "Self-test from Sole Engine WP at " . \gmdate("c") . ". Reply with OK.");
        if (!$ticket->wasAccepted()) {
            \wp_send_json_success(["result" => "fail", "detail" => "Submit rejected: " . ($ticket->getError() ?? "unknown")]);
            return;
        }
        $jobId = $ticket->getJobId();
        if ($jobId === null) {
            \wp_send_json_success(["result" => "fail", "detail" => "Submit accepted but getJobId() returned null."]);
            return;
        }
        $result = $this->pollLlm($llm, $jobId);
        if ($result === null) {
            \wp_send_json_success(["result" => "fail", "detail" => "getResult() returned null after polling."]);
            return;
        }
        if ($result->isPending()) {
            \wp_send_json_success(["result" => "fail", "detail" => "Still pending after " . self::MAX_POLL_ATTEMPTS . " poll attempts."]);
            return;
        }
        if ($result->isSuccessful()) {
            $reply = $result->getReply();
            if (!\is_string($reply) || $reply === "") {
                \wp_send_json_success(["result" => "fail", "detail" => "isSuccessful() is true but getReply() returned empty or non-string."]);
                return;
            }
            \wp_send_json_success(["result" => "pass", "detail" => "Job " . $jobId . " completed. Reply: " . $reply]);
            return;
        }
        \wp_send_json_success(["result" => "fail", "detail" => "Job failed with error: " . ($result->getError() ?? "unknown")]);
    }

    private function run_semantic_access(): void {
        $semantic = sole_engine_semantic();
        if (!($semantic instanceof \SoleEngineSemanticInterface)) {
            \wp_send_json_success(["result" => "fail", "detail" => "sole_engine_semantic() returned an unexpected type."]);
            return;
        }
        if (!sole_engine_semantic_enabled()) {
            $ticket = $semantic->submit("sole-engine-self-test", "relevance", "{}");
            if (!$ticket->wasAccepted() && $ticket->getError() === "semantic_disabled") {
                \wp_send_json_success(["result" => "pass", "detail" => "sole_engine_semantic() returns valid instance; disabled stub correctly rejects with semantic_disabled."]);
                return;
            }
            \wp_send_json_success(["result" => "fail", "detail" => "Semantic disabled but stub did not return semantic_disabled error."]);
            return;
        }
        \wp_send_json_success(["result" => "pass", "detail" => "sole_engine_semantic() returns a valid SoleEngineSemanticInterface instance."]);
    }

    private function run_semantic_full_flow(): void {
        if (!sole_engine_semantic_enabled()) {
            \wp_send_json_success(["result" => "skip", "detail" => "Semantic features are disabled. Enable in Advanced settings to run this test."]);
            return;
        }
        $semantic = sole_engine_semantic();
        $timestamp = \gmdate("c");
        $textA = "The weather is sunny and warm today. " . $timestamp;
        $textB = "It is a bright and hot day outside. " . $timestamp;
        $payload = \json_encode(["a" => $textA, "b" => $textB]);
        $ticket = $semantic->submit("sole-engine-self-test", "relevance", $payload);
        if (!$ticket->wasAccepted()) {
            \wp_send_json_success(["result" => "fail", "detail" => "Submit rejected: " . ($ticket->getError() ?? "unknown")]);
            return;
        }
        $jobId = $ticket->getJobId();
        if ($jobId === null) {
            \wp_send_json_success(["result" => "fail", "detail" => "Submit accepted but getJobId() returned null."]);
            return;
        }
        $result = $this->pollSemantic($semantic, $jobId);
        if ($result === null) {
            \wp_send_json_success(["result" => "fail", "detail" => "getResult() returned null after polling."]);
            return;
        }
        if ($result->isPending()) {
            \wp_send_json_success(["result" => "fail", "detail" => "Still pending after " . self::MAX_POLL_ATTEMPTS . " poll attempts."]);
            return;
        }
        if ($result->isSuccessful()) {
            $replyStr = $result->getReply();
            if (!\is_string($replyStr) || $replyStr === "") {
                \wp_send_json_success(["result" => "fail", "detail" => "isSuccessful() is true but getReply() returned empty or non-string."]);
                return;
            }
            $decoded = \json_decode($replyStr, true);
            if (!\is_array($decoded) || !isset($decoded["value"])) {
                \wp_send_json_success(["result" => "fail", "detail" => "getReply() returned string but JSON decode failed or missing 'value' key. Raw: " . $replyStr]);
                return;
            }
            \wp_send_json_success(["result" => "pass", "detail" => "Job " . $jobId . " completed. Relevance: " . $decoded["value"]]);
            return;
        }
        \wp_send_json_success(["result" => "fail", "detail" => "Job failed with error: " . ($result->getError() ?? "unknown")]);
    }

    private function run_llm_dedup(): void {
        $llm = sole_engine_llm();
        $payload = "Dedup self-test from Sole Engine WP.";
        $ticket1 = $llm->submit("sole-engine-self-test", "chat", $payload);
        if (!$ticket1->wasAccepted()) {
            \wp_send_json_success(["result" => "fail", "detail" => "First submit rejected: " . ($ticket1->getError() ?? "unknown")]);
            return;
        }
        $jobId1 = $ticket1->getJobId();
        $ticket2 = $llm->submit("sole-engine-self-test", "chat", $payload);
        if (!$ticket2->wasAccepted()) {
            \wp_send_json_success(["result" => "fail", "detail" => "Second submit rejected: " . ($ticket2->getError() ?? "unknown")]);
            return;
        }
        $jobId2 = $ticket2->getJobId();
        if ($jobId1 === $jobId2 && $jobId1 !== null) {
            \wp_send_json_success(["result" => "pass", "detail" => "Both submits returned same job ID (cache dedup working): " . $jobId1]);
        } else {
            \wp_send_json_success(["result" => "fail", "detail" => "Different job IDs returned: " . ($jobId1 ?? "null") . " vs " . ($jobId2 ?? "null")]);
        }
    }

    private function run_llm_bad_job(): void {
        $llm = sole_engine_llm();
        $result = $llm->getResult("nonexistent_job_" . \time());
        if ($result->isSuccessful()) {
            \wp_send_json_success(["result" => "fail", "detail" => "getResult() returned successful for a non-existent job ID."]);
            return;
        }
        if ($result->isPending()) {
            \wp_send_json_success(["result" => "fail", "detail" => "getResult() returned pending for a non-existent job ID."]);
            return;
        }
        $error = $result->getError();
        if (!\is_string($error) || $error === "") {
            \wp_send_json_success(["result" => "fail", "detail" => "getError() should return a non-empty string for a failed result."]);
            return;
        }
        \wp_send_json_success(["result" => "pass", "detail" => "Non-existent job correctly returns failure with error: " . $error]);
    }

    private function run_ticket_shape(): void {
        $llm = sole_engine_llm();
        $ticket = $llm->submit("sole-engine-self-test", "chat", "Shape test from Sole Engine WP at " . \gmdate("c") . ".");
        $checks = [];
        if (!\is_bool($ticket->wasAccepted())) {
            $checks[] = "wasAccepted() must return bool";
        }
        if ($ticket->wasAccepted()) {
            if (!\is_string($ticket->getJobId()) || $ticket->getJobId() === "") {
                $checks[] = "accepted ticket: getJobId() must return non-empty string";
            }
            if ($ticket->getError() !== null) {
                $checks[] = "accepted ticket: getError() must return null";
            }
        } else {
            if ($ticket->getJobId() !== null) {
                $checks[] = "rejected ticket: getJobId() must return null";
            }
            if (!\is_string($ticket->getError()) || $ticket->getError() === "") {
                $checks[] = "rejected ticket: getError() must return non-empty string";
            }
        }
        if (\count($checks) === 0) {
            $status = $ticket->wasAccepted() ? "accepted, jobId=" . $ticket->getJobId() : "rejected, error=" . $ticket->getError();
            \wp_send_json_success(["result" => "pass", "detail" => "Ticket shape correct. Status: " . $status]);
        } else {
            \wp_send_json_success(["result" => "fail", "detail" => \implode("; ", $checks)]);
        }
    }

    private function run_semantic_search_flow(): void {
        if (!sole_engine_semantic_enabled()) {
            \wp_send_json_success(["result" => "skip", "detail" => "Semantic features are disabled. Enable in Advanced settings to run this test."]);
            return;
        }
        $semantic = sole_engine_semantic();
        $payload = \json_encode(["query" => "test search from Sole Engine self-test"]);
        $ticket = $semantic->submit("sole-engine-self-test", "search", $payload);
        if (!$ticket->wasAccepted()) {
            \wp_send_json_success(["result" => "fail", "detail" => "Search submit rejected: " . ($ticket->getError() ?? "unknown")]);
            return;
        }
        $jobId = $ticket->getJobId();
        if ($jobId === null) {
            \wp_send_json_success(["result" => "fail", "detail" => "Search submit accepted but getJobId() returned null."]);
            return;
        }
        $result = $this->pollSemantic($semantic, $jobId);
        if ($result === null) {
            \wp_send_json_success(["result" => "fail", "detail" => "getResult() returned null after polling."]);
            return;
        }
        if ($result->isPending()) {
            \wp_send_json_success(["result" => "fail", "detail" => "Still pending after " . self::MAX_POLL_ATTEMPTS . " poll attempts."]);
            return;
        }
        if (!$result->isSuccessful()) {
            \wp_send_json_success(["result" => "fail", "detail" => "Search job failed with error: " . ($result->getError() ?? "unknown")]);
            return;
        }
        $replyStr = $result->getReply();
        if (!\is_string($replyStr) || $replyStr === "") {
            \wp_send_json_success(["result" => "fail", "detail" => "isSuccessful() is true but getReply() returned empty or non-string."]);
            return;
        }
        $decoded = \json_decode($replyStr, true);
        if (!\is_array($decoded)) {
            \wp_send_json_success(["result" => "fail", "detail" => "getReply() returned string but JSON decode failed. Raw: " . $replyStr]);
            return;
        }
        if (!\array_key_exists("hits", $decoded)) {
            \wp_send_json_success(["result" => "fail", "detail" => "JSON reply missing 'hits' key. Keys present: " . \implode(", ", \array_keys($decoded))]);
            return;
        }
        if (!\is_array($decoded["hits"])) {
            \wp_send_json_success(["result" => "fail", "detail" => "'hits' key is not an array. Type: " . \gettype($decoded["hits"])]);
            return;
        }
        $hitCount = \count($decoded["hits"]);
        \wp_send_json_success(["result" => "pass", "detail" => "Job " . $jobId . " completed. Search returned " . $hitCount . " hit(s)."]);
    }

    private function run_caller_blocklist(): void {
        $testCaller = "sole-engine-blocklist-test";
        $optionName = "sole_engine_caller_blocklist";

        try {
                                                              
            $current = \get_option($optionName, []);
            if (!\is_array($current)) {
                $current = [];
            }
            $alreadyBlocked = \in_array($testCaller, $current, true);
            if (!$alreadyBlocked) {
                $current[] = $testCaller;
                \update_option($optionName, $current);
            }

                                                                                 
            $llm = sole_engine_llm();
            $ticket = $llm->submit($testCaller, "chat", "Blocklist self-test — this should never reach the API.");

                                                                                    
            if (!$alreadyBlocked) {
                $this->removeTestCallerFromBlocklist($optionName, $testCaller);
            }
        } catch (\Throwable $e) {
            if (isset($alreadyBlocked) && !$alreadyBlocked) {
                $this->removeTestCallerFromBlocklist($optionName, $testCaller);
            }
            \wp_send_json_success(["result" => "fail", "detail" => "Exception: " . $e->getMessage()]);
            return;
        }

        if ($ticket->wasAccepted()) {
            \wp_send_json_success(["result" => "fail", "detail" => "Blocked caller was accepted — blocklist did not gate the submit."]);
            return;
        }
        if ($ticket->getError() !== "caller_blocked") {
            \wp_send_json_success(["result" => "fail", "detail" => "Expected error 'caller_blocked', got: " . ($ticket->getError() ?? "null")]);
            return;
        }
        \wp_send_json_success(["result" => "pass", "detail" => "Blocked caller correctly rejected with caller_blocked error."]);
    }

    private function removeTestCallerFromBlocklist(string $optionName, string $testCaller): void {
        $fresh = \get_option($optionName, []);
        if (!\is_array($fresh)) {
            $fresh = [];
        }
        $restored = \array_values(\array_filter($fresh, fn(string $c): bool => $c !== $testCaller));
        \update_option($optionName, $restored);
    }

    private function run_caller_credits(): void {
        $store = new Diagnostics_Store();
        $creditsBefore = $store->getCallerCredits();
        $before = $creditsBefore["sole-engine-self-test"] ?? 0.0;

                                                        
        $llm = sole_engine_llm();
        $ticket = $llm->submit("sole-engine-self-test", "chat", "Credit recording self-test at " . \gmdate("c") . ". Reply with OK.");
        if (!$ticket->wasAccepted()) {
            \wp_send_json_success(["result" => "fail", "detail" => "Submit rejected: " . ($ticket->getError() ?? "unknown")]);
            return;
        }

        $creditsAfter = $store->getCallerCredits();
        $after = $creditsAfter["sole-engine-self-test"] ?? 0.0;
        if ($after > $before) {
            \wp_send_json_success(["result" => "pass", "detail" => "Reported usage recorded. Before: " . $before . ", after: " . $after . " (+" . ($after - $before) . ")."]);
            return;
        }
        \wp_send_json_success(["result" => "fail", "detail" => "Reported usage not recorded. Before: " . $before . ", after: " . $after . "."]);
    }

    private function pollLlm(\SoleEngineLLMInterface $llm, string $jobId): ?\SoleEngineReplyStringInterface {
        $result = null;
        for ($i = 0; $i < self::MAX_POLL_ATTEMPTS; $i++) {
            $result = $llm->getResult($jobId);
            if (!$result->isPending()) {
                return $result;
            }
            if ($i < self::MAX_POLL_ATTEMPTS - 1) {
                \sleep(self::POLL_INTERVAL_SECONDS);
            }
        }
        return $result;
    }

    private function pollSemantic(\SoleEngineSemanticInterface $semantic, string $jobId): ?\SoleEngineReplyStringInterface {
        $result = null;
        for ($i = 0; $i < self::MAX_POLL_ATTEMPTS; $i++) {
            $result = $semantic->getResult($jobId);
            if (!$result->isPending()) {
                return $result;
            }
            if ($i < self::MAX_POLL_ATTEMPTS - 1) {
                \sleep(self::POLL_INTERVAL_SECONDS);
            }
        }
        return $result;
    }
}

   
                                                            
                                                                        
   
final class Routines_AdminTestInternal implements Routines_RoutineInterface {
    private const TESTS = [
        "ttl_resolver" => "Each error code returns the expected TTL value",
        "site_normalizer" => "URL normalization handles edge cases correctly",
        "error_log_write" => "Error log records and retrieves entries correctly",
        "config_readable" => "Config store reads endpoint and user key without error",
        "raw_health" => "Direct HTTP to API health endpoint returns valid response",
        "raw_submit" => "Direct HTTP submit to API returns valid response shape",
        "content_chunking" => "Content chunking splits text correctly at paragraph, sentence, and hard boundaries",
        "content_hash" => "Content hash is deterministic and changes with content",
    ];

    public function execute(): void {
        foreach (self::TESTS as $id => $description) {
            \add_action("wp_ajax_sole_engine_test_internal_" . $id, function () use ($id): void {
                if (!\current_user_can("manage_options")) {
                    \wp_send_json_error(["error" => "forbidden"], 403);
                    return;
                }
                \check_ajax_referer("sole_engine_diagnostics", "_wpnonce");
                $method = "run_" . $id;
                $this->$method();
            });
        }
    }

    public function renderTestTable(): void {
        echo "<table class=\"widefat striped sole-engine-tests\" role=\"table\">";
        echo "<thead role=\"rowgroup\"><tr role=\"row\"><th role=\"columnheader\">Test</th><th role=\"columnheader\">Description</th>"
            . "<th role=\"columnheader\" style=\"width:70px;\">Result</th><th role=\"columnheader\">Detail</th>"
            . "<th role=\"columnheader\" style=\"width:50px;\"></th></tr></thead>";
        echo "<tbody role=\"rowgroup\">";
        foreach (self::TESTS as $id => $description) {
            $prefix = "sole_engine_test_internal_" . $id;
            echo "<tr role=\"row\" id=\"" . \esc_attr($prefix) . "_row\">";
            echo "<td role=\"cell\">" . \esc_html($id) . "</td>";
            echo "<td role=\"cell\">" . \esc_html($description) . "</td>";
            echo "<td role=\"cell\" id=\"" . \esc_attr($prefix) . "_result\">-</td>";
            echo "<td role=\"cell\" id=\"" . \esc_attr($prefix) . "_detail\" style=\"white-space:pre-wrap;\">-</td>";
            echo "<td role=\"cell\"><button type=\"button\" class=\"button\" id=\"" . \esc_attr($prefix) . "_run\">Run</button></td>";
            echo "</tr>";
        }
        echo "</tbody>";
        echo "</table>";
        echo "<div style=\"margin-top:8px;\">";
        $allIds = \array_keys(self::TESTS);
        echo "<button type=\"button\" class=\"button\" id=\"sole_engine_run_all_internal\" data-category=\"internal\" data-test-ids=\"" . \esc_attr(\implode(",", $allIds)) . "\" data-all-ids=\"" . \esc_attr(\implode(",", $allIds)) . "\">Run All Internal</button>";
        echo "</div>";
    }

    private function run_ttl_resolver(): void {
                                                                                
                                                                            
        $resolver = new Engine_ErrorTtlResolver();
        $check = new Routines_TtlPostureCheck();
        $violations = $check->findViolations($resolver);

        if (\count($violations) === 0) {
            \wp_send_json_success([
                "result" => "pass",
                "detail" => "Caching posture holds: administrator-cure faults uncached, quota_exceeded cached, retired terms inert, default "
                    . $check->describeDefault($resolver) . "s."
            ]);
            return;
        }
        \wp_send_json_success(["result" => "fail", "detail" => "Posture violated: " . \implode("; ", $violations)]);
    }

    private function run_site_normalizer(): void {
        $normalizer = new Engine_SiteIdNormalizer();
        $cases = [
            ["https://example.com/", "https://example.com"],
            ["HTTPS://Example.COM/path/", "https://example.com/path"],
            ["http://example.com:80", "http://example.com"],
            ["https://example.com:443", "https://example.com"],
            ["http://example.com:8080", "http://example.com:8080"],
            ["", ""],
        ];
        $failures = [];
        foreach ($cases as $case) {
            $actual = $normalizer->normalize($case[0]);
            if ($actual !== $case[1]) {
                $failures[] = "'" . $case[0] . "' => expected '" . $case[1] . "', got '" . $actual . "'";
            }
        }
        if (\count($failures) === 0) {
            \wp_send_json_success(["result" => "pass", "detail" => "All " . \count($cases) . " normalization cases passed."]);
        } else {
            \wp_send_json_success(["result" => "fail", "detail" => \implode("; ", $failures)]);
        }
    }

    private function run_error_log_write(): void {
        $diagnostics = new Diagnostics_Factory();
        $store = $diagnostics->makeStore();
        $testCode = "selftest_" . \time();
        $store->recordError($testCode, "selftest", \gmdate("c"));
        $log = $store->getErrorLog();
        $found = false;
        foreach ($log as $entry) {
            if (isset($entry["code"]) && $entry["code"] === $testCode && isset($entry["context"]) && $entry["context"] === "selftest") {
                $found = true;
                break;
            }
        }
        if ($found) {
            \wp_send_json_success(["result" => "pass", "detail" => "Recorded error '" . $testCode . "' and found it in the log (" . \count($log) . " entries total)."]);
        } else {
            \wp_send_json_success(["result" => "fail", "detail" => "Recorded error '" . $testCode . "' but could not find it in the log."]);
        }
    }

    private function run_config_readable(): void {
        $config = new Config_Factory();
        $store = $config->makeStore();
        $endpoint = $store->getEndpoint();
        if ($endpoint === null) {
            \wp_send_json_success(["result" => "fail", "detail" => "Endpoint configuration is invalid."]);
            return;
        }
        $endpointStatus = "set (" . \strlen($endpoint) . " chars)";
        $credential = Routines_CredentialStatusReading::read($store, (new Diagnostics_Factory())->makeStore());
        \wp_send_json_success(["result" => "pass", "detail" => "Endpoint: " . $endpointStatus . ". Saved user key: " . $credential["label"] . "."]);
    }

    private function run_raw_health(): void {
        $config = new Config_Factory();
        $store = $config->makeStore();
        $endpoint = $store->getEndpoint();
        if ($endpoint === null) {
            \wp_send_json_success(["result" => "skip", "detail" => "Endpoint configuration is invalid."]);
            return;
        }
        $http = new Http_Factory();
        $client = $http->makeClient(10);
        $response = $client->getJson(\rtrim($endpoint, "/") . "/v1/health");
        if ($response->getError() !== null) {
            \wp_send_json_success(["result" => "fail", "detail" => "HTTP error reaching " . $endpoint . "/v1/health"]);
            return;
        }
        if ($response->getStatus() < 200 || $response->getStatus() >= 300) {
            \wp_send_json_success(["result" => "fail", "detail" => "Health endpoint returned HTTP " . $response->getStatus()]);
            return;
        }
        $decoded = \json_decode($response->getBody(), true);
        if (!\is_array($decoded)) {
            \wp_send_json_success(["result" => "fail", "detail" => "Health endpoint returned invalid JSON."]);
            return;
        }
        $status = isset($decoded["status"]) && \is_string($decoded["status"]) ? $decoded["status"] : "unknown";
        \wp_send_json_success(["result" => "pass", "detail" => "Engine service health responded (this does not verify the saved user key): status=" . $status]);
    }

    private function run_raw_submit(): void {
        $config = new Config_Factory();
        $store = $config->makeStore();
        $endpoint = $store->getEndpoint();
        $userKey = $store->getUserKey();
        if ($endpoint === null) {
            \wp_send_json_success(["result" => "skip", "detail" => "Endpoint configuration is invalid."]);
            return;
        }
        if ($userKey === null) {
            \wp_send_json_success(["result" => "skip", "detail" => "Endpoint or user key not configured."]);
            return;
        }
        $http = new Http_Factory();
        $client = $http->makeClient(10);
        $payload = [
            "user_key" => $userKey,
            "site_id" => (new Engine_SiteIdResolver())->resolve(\home_url()),
            "task" => "chat",
            "payload" => "Raw submit self-test at " . \gmdate("c"),
            "options" => null,
        ];
        $response = $client->postJson($endpoint . "/v1/tasks/submit", $payload);
        if ($response->getError() !== null) {
            \wp_send_json_success(["result" => "fail", "detail" => "HTTP error reaching submit endpoint."]);
            return;
        }
        $decoded = \json_decode($response->getBody(), true);
        if (!\is_array($decoded)) {
            \wp_send_json_success(["result" => "fail", "detail" => "Submit endpoint returned HTTP " . $response->getStatus() . " with invalid JSON."]);
            return;
        }
        if (isset($decoded["was_accepted"]) && $decoded["was_accepted"] === true) {
            (new Diagnostics_Factory())->makeStore()->recordCredentialEvidence($userKey, "verified", \gmdate("c"));
            $jobId = isset($decoded["job_id"]) ? $decoded["job_id"] : "none";
            \wp_send_json_success(["result" => "pass", "detail" => "Submit accepted. job_id=" . $jobId]);
        } else {
            $errorCode = isset($decoded["error"]["code"]) ? $decoded["error"]["code"] : "unknown";
            if ($errorCode === "user_key_invalid") {
                (new Diagnostics_Factory())->makeStore()->recordCredentialEvidence($userKey, "invalid", \gmdate("c"));
                \wp_send_json_success(["result" => "fail", "detail" => "Submit rejected by API: user_key_invalid. Replace the saved user key with a valid key from your SOLE account, then verify it again."]);
                return;
            }
            \wp_send_json_success(["result" => "fail", "detail" => "Submit rejected by API: " . $errorCode]);
        }
    }

    private function run_content_chunking(): void {
        $processor = (new Indexing_Factory())->makeContentProcessor();
        $failures = [];

                                                      
        $post1 = new \WP_Post((object) [
            "ID" => 0,
            "post_title" => "Test Title",
            "post_content" => "Short paragraph here.",
            "post_excerpt" => "",
        ]);
        $chunks1 = $processor->chunkPost($post1);
        $contentChunks1 = \array_values(\array_filter($chunks1, function ($c) { return $c["field"] === "post_content"; }));
        if (\count($contentChunks1) !== 1) {
            $failures[] = "short text: expected 1 content chunk, got " . \count($contentChunks1);
        }

                                                           
        $post2 = new \WP_Post((object) [
            "ID" => 0,
            "post_title" => "",
            "post_content" => "Paragraph one.\n\nParagraph two.\n\nParagraph three.",
            "post_excerpt" => "",
        ]);
        $chunks2 = $processor->chunkPost($post2);
        $contentChunks2 = \array_values(\array_filter($chunks2, function ($c) { return $c["field"] === "post_content"; }));
        if (\count($contentChunks2) !== 3) {
            $failures[] = "paragraph split: expected 3 content chunks, got " . \count($contentChunks2);
        }

                                                                                 
        $longParagraph = "";
        for ($i = 0; $i < 25; $i++) {
            $longParagraph .= "This is sentence number " . $i . " in a very long paragraph that keeps going and going. ";
        }
        $post3 = new \WP_Post((object) [
            "ID" => 0,
            "post_title" => "",
            "post_content" => $longParagraph,
            "post_excerpt" => "",
        ]);
        $chunks3 = $processor->chunkPost($post3);
        $contentChunks3 = \array_values(\array_filter($chunks3, function ($c) { return $c["field"] === "post_content"; }));
        if (\count($contentChunks3) < 2) {
            $failures[] = "sentence split: expected >=2 content chunks for long paragraph, got " . \count($contentChunks3);
        }
        foreach ($contentChunks3 as $chunk) {
            if (\mb_strlen($chunk["text"]) > 1500) {
                $failures[] = "sentence split: chunk exceeds 1500 chars (" . \mb_strlen($chunk["text"]) . ")";
                break;
            }
        }

                                                                              
        $longSentence = \str_repeat("word ", 400);
        $post4 = new \WP_Post((object) [
            "ID" => 0,
            "post_title" => "",
            "post_content" => \trim($longSentence),
            "post_excerpt" => "",
        ]);
        $chunks4 = $processor->chunkPost($post4);
        $contentChunks4 = \array_values(\array_filter($chunks4, function ($c) { return $c["field"] === "post_content"; }));
        if (\count($contentChunks4) < 2) {
            $failures[] = "hard split: expected >=2 content chunks for 2000-char sentence, got " . \count($contentChunks4);
        }
        foreach ($contentChunks4 as $chunk) {
            if (\mb_strlen($chunk["text"]) > 1500) {
                $failures[] = "hard split: chunk exceeds 1500 chars (" . \mb_strlen($chunk["text"]) . ")";
                break;
            }
        }

                                           
        $cjkText = \str_repeat("This is a test sentence with mixed content here", 20) . "\xe3\x80\x82 " . \str_repeat("Another sentence follows here with more text added", 20) . "\xef\xbc\x81";
        $post5 = new \WP_Post((object) [
            "ID" => 0,
            "post_title" => "",
            "post_content" => $cjkText,
            "post_excerpt" => "",
        ]);
        $chunks5 = $processor->chunkPost($post5);
        $contentChunks5 = \array_values(\array_filter($chunks5, function ($c) { return $c["field"] === "post_content"; }));
        if (\count($contentChunks5) < 2) {
            $failures[] = "CJK split: expected >=2 content chunks with CJK sentence boundaries, got " . \count($contentChunks5);
        }

        if (\count($failures) === 0) {
            \wp_send_json_success(["result" => "pass", "detail" => "All 5 chunking cases passed (short, paragraph, sentence, hard, CJK)."]);
        } else {
            \wp_send_json_success(["result" => "fail", "detail" => \implode("; ", $failures)]);
        }
    }

    private function run_content_hash(): void {
        $processor = (new Indexing_Factory())->makeContentProcessor();
        $failures = [];

                                             
        $postA = new \WP_Post((object) [
            "ID" => 0,
            "post_title" => "Determinism Test",
            "post_content" => "The quick brown fox jumps over the lazy dog.",
            "post_excerpt" => "A test excerpt.",
        ]);
        $postB = new \WP_Post((object) [
            "ID" => 0,
            "post_title" => "Determinism Test",
            "post_content" => "The quick brown fox jumps over the lazy dog.",
            "post_excerpt" => "A test excerpt.",
        ]);
        $hashA = $processor->computeContentHash($postA);
        $hashB = $processor->computeContentHash($postB);
        if ($hashA !== $hashB) {
            $failures[] = "determinism: same content produced different hashes";
        }

                                                       
        $postC = new \WP_Post((object) [
            "ID" => 0,
            "post_title" => "Different Title",
            "post_content" => "Completely different content here.",
            "post_excerpt" => "",
        ]);
        $hashC = $processor->computeContentHash($postC);
        if ($hashA === $hashC) {
            $failures[] = "uniqueness: different content produced the same hash";
        }

                                                 
        if (!\preg_match('/^[0-9a-f]{64}$/', $hashA)) {
            $failures[] = "format: hash is not 64 lowercase hex chars, got: " . $hashA;
        }

        if (\count($failures) === 0) {
            \wp_send_json_success(["result" => "pass", "detail" => "All 3 hash tests passed (determinism, uniqueness, format)."]);
        } else {
            \wp_send_json_success(["result" => "fail", "detail" => \implode("; ", $failures)]);
        }
    }
}

   
                                                                 
                                                                                
                                                                               
                                                                              
   
final class Routines_AiProvider implements Routines_RoutineInterface {
    public function execute(): void {
                                                                              
                                                                                
                                                                               
        \add_action("init", function (): void {
            if (!\function_exists("wp_ai_client_prompt")) {
                return;
            }
                                                                             
                                                                       
                                       
            if (!\interface_exists("WordPress\\AiClient\\Providers\\Contracts\\ProviderInterface")) {
                return;
            }
            $config = (new Config_Factory())->makeStore();
            if (!($config instanceof Config_WpAiInterface) || !$config->isWpProviderEnabled()) {
                return;
            }
            require_once __DIR__ . "/ai_provider.php";
            \WordPress\AiClient\AiClient::defaultRegistry()->registerProvider(AiProvider_Provider::class);
        }, 10);
    }
}

   
                                                                        
   
final class Routines_Indexing implements Routines_RoutineInterface {
    public function execute(): void {
        $indexing = new Indexing_Factory();
        $schedule = $indexing->makeSchedule();

                                                                               
                                                                              
                                                                              
                                                                               
                                                                               
                                         
        $schedule->seed();
        $indexing->makeInitialObservation()->register();

        $configFactory = new Config_Factory();
        $configStore = $configFactory->makeStore();
        $controls = $indexing->makeManualControls();
        $lifecycle = $indexing->makePostLifecycle();
        \add_action("updated_option", function (mixed $option, mixed $old, mixed $new) use ($configStore, $lifecycle): void {
            if ($option === "sole_engine_semantic_enabled" && $old !== $new && $configStore->isSemanticEnabled()) {
                $lifecycle->onSemanticEnabled();
            }
        }, 10, 3);
        \add_action("woocommerce_after_product_object_save", function (mixed $product) use ($lifecycle): void {
            if (!\is_object($product) || !\method_exists($product, "get_id")) {
                return;
            }
            $postId = $product->get_id();
            if (\is_int($postId) && $postId > 0) {
                $lifecycle->onWooProductSaved($postId);
            }
        }, 10, 1);
        foreach (["edited_term", "delete_term"] as $termHook) {
            \add_action($termHook, function (mixed $termId, mixed $termTaxonomyId, mixed $taxonomy) use ($lifecycle): void {
                if (\is_string($taxonomy) && \str_starts_with($taxonomy, "pa_")) {
                    $lifecycle->onWooTaxonomyChanged();
                }
            }, 10, 3);
        }
        \add_action("set_object_terms", function (mixed $objectId, mixed $terms, mixed $termIds, mixed $taxonomy) use ($lifecycle): void {
            if (\is_int($objectId) && \is_string($taxonomy) && \str_starts_with($taxonomy, "pa_")) {
                $lifecycle->onWooProductSaved($objectId);
            }
        }, 10, 4);
        \add_action("deleted_term_relationships", function (mixed $objectId, mixed $termIds, mixed $taxonomy) use ($lifecycle): void {
            if (\is_int($objectId) && \is_string($taxonomy) && \str_starts_with($taxonomy, "pa_")) {
                $lifecycle->onWooProductSaved($objectId);
            }
        }, 10, 3);
        foreach (["added_post_meta", "updated_post_meta", "deleted_post_meta"] as $metaHook) {
            \add_action($metaHook, function (mixed $metaIds, mixed $postId, mixed $key) use ($lifecycle): void {
                if (\is_int($postId) && $key === "_product_attributes") {
                    $lifecycle->onWooProductSaved($postId);
                }
            }, 10, 3);
        }
        foreach (["woocommerce_attribute_updated", "woocommerce_attribute_deleted"] as $attributeHook) {
            \add_action($attributeHook, function () use ($lifecycle): void {
                $lifecycle->onWooTaxonomyChanged();
            }, 10, 0);
        }
        \add_action("activated_plugin", function (string $plugin) use ($lifecycle): void {
            if ($plugin === "woocommerce/woocommerce.php") {
                $lifecycle->onWooTaxonomyChanged();
            }
        }, 10, 1);

        if (!$configStore->isSemanticEnabled()) {
            $schedule->stopAll();

                                                                         
                                                                            
                                                                               
                                                                                
                                                                              
                                                                            
                                                                             
                                       
            $refuse = function () use ($controls): void {
                if (!\current_user_can("manage_options")) {
                    \wp_send_json_error(["error" => "forbidden"], 403);
                    return;
                }
                \check_ajax_referer("sole_engine_diagnostics", "_wpnonce");
                $this->send($controls->refuseWhileDisabled());
            };
            \add_action("wp_ajax_sole_engine_bulk_index_trigger", $refuse);
            \add_action("wp_ajax_sole_engine_index_status", $refuse);
            \add_action("wp_ajax_sole_engine_reindex_all_trigger", $refuse);
            \add_action("wp_ajax_sole_engine_retry_stopped_trigger", $refuse);

                                                                                 
                                                                             
                                            
            $fieldMoves = $indexing->makeFieldMoveGuard();
            \add_action("wp_after_insert_post", function (int $postId, \WP_Post $post, bool $update, ?\WP_Post $postBefore = null) use ($fieldMoves): void {
                $fieldMoves->onPostSavedWhileDisabled($postId, $postBefore);
            }, 10, 4);
            return;
        }

        \add_action("wp_after_insert_post", function (int $postId, \WP_Post $post, bool $update, ?\WP_Post $postBefore = null) use ($lifecycle): void {
            $lifecycle->onPostSaved($postId, $post, $update, $postBefore);
        }, 10, 4);

        \add_action("before_delete_post", function (int $postId) use ($lifecycle): void {
            $lifecycle->onPostDeleted($postId);
        }, 10, 1);

        \add_action("transition_post_status", function (string $newStatus, string $oldStatus, \WP_Post $post) use ($lifecycle): void {
            $lifecycle->onStatusTransition($newStatus, $oldStatus, $post);
        }, 10, 3);

        $bulkIndexer = $indexing->makeBulkIndexer();

                                
        \add_filter("cron_schedules", function (array $schedules): array {
            if (!isset($schedules["sole_engine_every_minute"])) {
                $schedules["sole_engine_every_minute"] = [
                    "interval" => 60,
                    "display" => "Every Minute (Sole Engine)",
                ];
            }
            return $schedules;
        });

                              
        \add_action(Indexing_BulkIndexerInterface::CRON_HOOK, function () use ($bulkIndexer): void {
            $bulkIndexer->processBatch();
        });

                                            
        \add_action("wp_ajax_sole_engine_bulk_index_trigger", function () use ($controls): void {
            if (!\current_user_can("manage_options")) {
                \wp_send_json_error(["error" => "forbidden"], 403);
                return;
            }
            \check_ajax_referer("sole_engine_diagnostics", "_wpnonce");
            $this->send($controls->runBatch());
        });

                                  
        \add_action("wp_ajax_sole_engine_index_status", function () use ($controls): void {
            if (!\current_user_can("manage_options")) {
                \wp_send_json_error(["error" => "forbidden"], 403);
                return;
            }
            \check_ajax_referer("sole_engine_diagnostics", "_wpnonce");
            $this->send($controls->readStatus());
        });

                                                                             
                                                                               
        $reindexPoller = $indexing->makeReindexPoller();

        \add_action(Indexing_ReindexPollerInterface::CRON_HOOK, function () use ($indexing): void {
                                                                               
            $indexing->makeDailyReconciliation()->run();
        }, 10, 0);

                                                                             
        $schedule->armOnRequest();

                                                                               
                                                                                 
                                                                                
        \add_action(
            "sole_engine_settings_page_registered",
            function (string $hookSuffix) use ($bulkIndexer, $reindexPoller): void {
                \add_action("load-" . $hookSuffix, function () use ($bulkIndexer, $reindexPoller): void {
                    if (!\current_user_can("manage_options")) {
                        return;
                    }
                    $bulkIndexer->maybeSchedule();
                    $reindexPoller->maybeSchedule();
                });
            },
            10,
            1
        );

                                                                               
                                                                          
                                                                           
                                  
        \add_action("wp_ajax_sole_engine_reindex_all_trigger", function () use ($controls): void {
            if (!\current_user_can("manage_options")) {
                \wp_send_json_error(["error" => "forbidden"], 403);
                return;
            }
            \check_ajax_referer("sole_engine_diagnostics", "_wpnonce");
            $this->send($controls->reindexEverything());
        });

                                                                                 
        \add_action("wp_ajax_sole_engine_retry_stopped_trigger", function () use ($controls): void {
            if (!\current_user_can("manage_options")) {
                \wp_send_json_error(["error" => "forbidden"], 403);
                return;
            }
            \check_ajax_referer("sole_engine_diagnostics", "_wpnonce");
            $this->send($controls->retryStopped());
        });
    }

    private function send(Indexing_ControlReplyInterface $reply): void {
        if ($reply->isSuccessful()) {
            \wp_send_json_success($reply->payload());
            return;
        }
        \wp_send_json_error($reply->payload());
    }
}

   
                                            
   
final class Routines_Main implements Routines_RoutineInterface {
    public function execute(): void {
        (new Routines_AdminConsole())->execute();
        (new Routines_AdminDiagnostics())->execute();
        (new Routines_AdminSettings())->execute();
        (new Routines_AdminTestExternal())->execute();
        (new Routines_AdminTestInternal())->execute();
        (new Routines_Indexing())->execute();
        (new Routines_AiProvider())->execute();
    }
}

                                                                          
                                         
final class Routines_OwnerReader implements Routines_OwnerReaderInterface {
    public function __construct(
        private readonly Config_StoreInterface $config,
        private readonly Diagnostics_StoreInterface $diagnostics
    ) {
    }

    public function read(): Routines_OwnerReadingInterface {
        return $this->readAfterCheck(null);
    }

    public function readAfterCheck(?string $error): Routines_OwnerReadingInterface {
        $credential = Routines_CredentialStatusReading::read($this->config, $this->diagnostics);
        $state = $credential["state"];
        $checkedAt = $credential["checked_at"];
        $isVerified = $state === \SoleEngineCredentialReadinessInterface::STATE_VERIFIED;
        $isInvalid = $state === \SoleEngineCredentialReadinessInterface::STATE_INVALID;
        $account = $isVerified ? $this->readAccountRecord() : null;
        [$accountStatus, $accountCheckedAt] = match (true) {
            $state === \SoleEngineCredentialReadinessInterface::STATE_MISSING => ["not configured", "never"],
            $isInvalid => ["unavailable — saved key invalid", $checkedAt ?? "never"],
            !$isVerified => ["not verified for saved key", "never"],
            $account === null => ["not checked for this key and Engine", "never"],
            default => [$account->getStatus() !== "" ? $account->getStatus() : "unknown", $account->getCheckedAt()],
        };
                                                                           
                                                                               
        $saysNothing = $error !== null
            && $error !== "user_key_invalid"
            && $state !== \SoleEngineCredentialReadinessInterface::STATE_MISSING;
        if ($saysNothing) {
            [$accountStatus, $accountCheckedAt] = ["error", "error"];
        }
        $quota = Routines_QuotaPresentation::fromQuota($account?->getQuota() ?? [], $account !== null);
        return new Routines_OwnerReading(
            [
                "sole_engine_account_status" => $accountStatus,
                "sole_engine_account_checked_at" => $accountCheckedAt,
                "sole_engine_quota_used" => $quota["quota_display"],
                "sole_engine_quota_usage" => $quota["quota_percent_display"],
                "sole_engine_key_label" => $credential["label"],
                "sole_engine_key_action" => $credential["remediation"],
                "sole_engine_key_accepted_at" => $isVerified ? ($checkedAt ?? "unknown") : "none for saved key",
                "sole_engine_key_last_error" => $isInvalid ? "user_key_invalid" : "none for saved key",
                "sole_engine_key_last_error_at" => $isInvalid ? ($checkedAt ?? "unknown") : "none for saved key",
                "sole_engine_diagnostics_summary" => Routines_DiagnosticsSummary::forAccountOutcome(
                    !$saysNothing,
                    $error,
                    $this->diagnostics->getLastHealthStatus(),
                    $state,
                    $account?->getStatus()
                ),
            ],
            Routines_CredentialStatusReading::noticeFor($state)
        );
    }

                                                                     
    private function readAccountRecord(): ?Diagnostics_AccountReadingInterface {
        $endpoint = $this->config->getEndpoint();
        $userKey = $this->config->getUserKey();
        if ($endpoint === null || $userKey === null) {
            return null;
        }
        return $this->diagnostics->getAccountReading(\rtrim($endpoint, "/"), $userKey);
    }
}

final class Routines_OwnerReading implements Routines_OwnerReadingInterface {
       
                                          
                                                          
       
    public function __construct(
        private readonly array $fields,
        private readonly ?array $notice
    ) {
    }

    public function getField(string $id): string {
        return $this->fields[$id];
    }

    public function getNotice(): ?array {
        return $this->notice;
    }

    public function toArray(): array {
        return ["fields" => $this->fields, "notice" => $this->notice];
    }
}

final class Routines_PurgeTarget implements Routines_PurgeTargetInterface {
    private string $base;
    private string $siteId;
    private string $userKey;

    public function __construct(string $base, string $siteId, string $userKey) {
        $this->base = $base;
        $this->siteId = $siteId;
        $this->userKey = $userKey;
    }

    public function getBase(): string {
        return $this->base;
    }

    public function getSiteId(): string {
        return $this->siteId;
    }

    public function getUrl(): string {
        return $this->base . "/v1/sites/purge";
    }

    public function getPayload(): array {
        return [
            "user_key" => $this->userKey,
            "site_id" => $this->siteId,
            "reason" => "admin_request",
        ];
    }

    public function getBinding(): string {
                                                                          
                                                                           
                        
        return \wp_hash(\implode("\0", ["sole-engine-purge-target", $this->base, $this->siteId, $this->userKey]));
    }

    public function isBoundBy(string $binding): bool {
        return \hash_equals($this->getBinding(), $binding);
    }
}
